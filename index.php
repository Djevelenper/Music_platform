<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$allGenres = ['Rock', 'Jazz', 'Folk', 'Soul', 'Blues', 'Pop', 'Punk', 'Reggae', 'Modern folk', 'Hip-hop', 'Metal', 'Rnb'];

if (isset($_GET['id'])) {
    $videoId = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?");
    $stmt->execute([$videoId]);
}

$searchQuery = "SELECT videos.*, users.username, users.avatar FROM videos JOIN users ON videos.user_id = users.id WHERE 1=1";
$searchParams = [];

$searchTerm = $_GET['search'] ?? '';
$selectedGenres = $_GET['genres'] ?? [];

if (!empty($searchTerm)) {
    $searchQuery .= " AND title LIKE ?";
    $searchParams[] = "%$searchTerm%";
}

if (!empty($selectedGenres) && is_array($selectedGenres)) {
    $genreCondition = implode(' OR ', array_fill(0, count($selectedGenres), "genres LIKE ?"));
    $searchQuery .= " AND ($genreCondition)";
    foreach ($selectedGenres as $genre) {
        $searchParams[] = "%$genre%";
    }
}

$searchQuery .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($searchQuery);
$stmt->execute($searchParams);
?>

<main>
    <form action="index.php" method="GET">
        <input type="text" name="search" placeholder="Pretraži pesme..." value="<?= htmlspecialchars($searchTerm) ?>">
        <div class="genres-checkbox">
            <?php foreach ($allGenres as $genre): ?>
                <label>
                    <input type="checkbox" name="genres[]" value="<?= htmlspecialchars($genre) ?>"
                    <?= in_array($genre, (array) $selectedGenres) ? 'checked' : '' ?>
                           >
                           <?= htmlspecialchars($genre) ?>
                </label>
            <?php endforeach; ?>
        </div>
        <button type="submit">Pretraži</button>
    </form>

    <button id="radio-btn">Pusti Radio</button>

    <h2>Najnovije pesme</h2>
    <div class="videos">
        <?php while ($video = $stmt->fetch()): ?>
            <div class="video-item">
                <a href="video.php?id=<?= $video['id'] ?>">
                    <video width="320" height="180" controls data-id="<?= $video['id'] ?>">
                        <source src="<?= htmlspecialchars($video['video_path']) ?>" type="video/mp4">
                    </video>
                    
                    <div class="user-info">
                        <a href="user_profile.php?id=<?= htmlspecialchars($video['user_id']) ?>">
                            <img class="user-avatar" src="uploads/<?= htmlspecialchars($video['avatar'] ?? 'default-avatar.png') ?>" width="50" height="50" alt="Korisnički Avatar">
                        </a>
                        <p class="username"><?= htmlspecialchars($video['username']) ?></p>
                    </div>
                    <h3><?= htmlspecialchars($video['title']) ?></h3>
                </a>
                <p>Cena: <?= number_format($video['price'], 2) ?> €</p>
                <p>Pregledi: <?= $video['views'] ?></p>
                <p>Žanrovi: <?= htmlspecialchars(implode(', ', array_map('trim', explode(',', $video['genres'])))) ?></p>
                
                <div class="button-group">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="reserve.php" method="POST">
                            <input type="hidden" name="video_id" value="<?= $video['id'] ?>">
                            <button type="submit">Rezerviši</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn">Prijavite se za rezervaciju</a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="add_to_playlist.php" method="POST">
                            <input type="hidden" name="video_id" value="<?= $video['id'] ?>">
                            <button type="submit">Dodaj na plejlistu</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn">Prijavite se za dodavanje na plejlistu</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<!-- MINI PLAYER -->
<div id="mini-player" class="hidden">
    <video id="mini-video" controls></video>
    <button id="close-mini">x</button>
</div>

<script>
   document.addEventListener('DOMContentLoaded', function () {
    const videos = document.querySelectorAll('video');
    const miniPlayer = document.getElementById('mini-player');
    const miniVideo = document.getElementById('mini-video');
    const closeMiniBtn = document.getElementById('close-mini');
    let activeVideo = null;

    // Pauzira sve ostale video klipove osim aktivnog
    videos.forEach(video => {
        video.addEventListener('play', function () {
            videos.forEach(v => {
                if (v !== video)
                    v.pause();
            });
            activeVideo = video;

            // Poziv ka update_views.php (brojanje pregleda)
            const videoId = video.dataset.id;
            fetch('update_views.php?id=' + videoId, {
                method: 'GET'
            });
        }, { once: true });
    });

    // Mini video player koji se pojavljuje pri skrolovanju
    window.addEventListener('scroll', function () {
        if (activeVideo && activeVideo.currentTime > 0) {
            const rect = activeVideo.getBoundingClientRect();
            if (rect.top < -100 || rect.bottom > window.innerHeight + 100) {
                miniPlayer.style.display = 'block';
                miniVideo.src = activeVideo.querySelector('source').src;
                miniVideo.currentTime = activeVideo.currentTime;
                miniVideo.play();
                activeVideo.pause();
            }
        }
    });

    closeMiniBtn.addEventListener('click', function () {
        miniPlayer.style.display = 'none';
        if (activeVideo) {
            activeVideo.currentTime = miniVideo.currentTime;
            activeVideo.play();
        }

        // Pauzira mini video kada se zatvori
        miniVideo.pause();
    });

    // Funkcija koja pokreće pesme jednu za drugom
    const radioBtn = document.getElementById('radio-btn');
    const videoElements = document.querySelectorAll('video');
    let currentVideoIndex = 0;

    function playNextSong() {
        const videos = Array.from(videoElements);
        if (videos.length === 0)
            return;

        if (currentVideoIndex >= videos.length) {
            currentVideoIndex = 0; // Vratiti na početak kada dođe do kraja
        }

        const currentVideo = videos[currentVideoIndex];
        currentVideo.play();

        // Kada se pesma završi, pokreni sledeću
        currentVideo.addEventListener('ended', function () {
            currentVideoIndex++;
            if (currentVideoIndex >= videos.length) {
                currentVideoIndex = 0; // Ponovo na početak kad dođe do kraja
            }
            playNextSong();
        });
    }

    // Kada korisnik klikne na dugme 'Pusti Radio'
    radioBtn.addEventListener('click', function () {
        playNextSong(); // Početi sa prvom pesmom
    });

   
});

</script>

<?php include 'includes/footer.php'; ?>
