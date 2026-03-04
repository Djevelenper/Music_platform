<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $sql = "SELECT * FROM videos WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $videos = $stmt->fetchAll();

    $sql_user = "SELECT username, avatar FROM users WHERE id = ?";
    $stmt_user = $pdo->prepare($sql_user);
    $stmt_user->execute([$user_id]);
    $user = $stmt_user->fetch();

    if (!$user) {
        echo "Korisnik nije pronađen.";
        exit;
    }
} else {
    echo "Nema ID korisnika.";
    exit;
}
?>

<h2><?= htmlspecialchars($user['username']) ?></h2>
<div class="avatar">
    <img src="uploads/<?= htmlspecialchars($user['avatar'] ?? 'default-avatar.png') ?>" alt="Avatar" width="100" height="100">
</div>
<br><br>

<button id="radio-btn">Pusti Radio</button>

<h2>Pesme korisnika: <?= htmlspecialchars($user['username']) ?></h2>
<?php if ($videos): ?>
    <div class="videos">
        <?php foreach ($videos as $video): ?>
            <div class="video-item">
                <a href="video.php?id=<?= $video['id'] ?>">
                    <video width="320" height="180" controls data-id="<?= $video['id'] ?>">
                        <source src="<?= htmlspecialchars($video['video_path']) ?>" type="video/mp4">
                    </video>
                </a>
                <h3><?= htmlspecialchars($video['title']) ?></h3>
                <p>Cena: <?= number_format($video['price'], 2) ?> €</p>
                <p>Pregledi: <?= $video['views'] ?></p>
                <p>Žanrovi: <?= htmlspecialchars(implode(', ', array_map('trim', explode(',', $video['genres'])))) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Ovaj korisnik još nije postavio videe.</p>
<?php endif; ?>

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

    videos.forEach(video => {
        video.addEventListener('play', function () {
            videos.forEach(v => {
                if (v !== video)
                    v.pause();
            });
            activeVideo = video;
        });
    });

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
        miniVideo.pause();
    });

    const radioBtn = document.getElementById('radio-btn');
    const videoElements = document.querySelectorAll('video');
    let currentVideoIndex = 0;

    function playNextSong() {
        const videos = Array.from(videoElements);
        if (videos.length === 0)
            return;

        if (currentVideoIndex >= videos.length) {
            currentVideoIndex = 0;
        }

        const currentVideo = videos[currentVideoIndex];
        currentVideo.play();

        currentVideo.addEventListener('ended', function onEnd() {
            currentVideo.removeEventListener('ended', onEnd);
            currentVideoIndex++;
            playNextSong();
        });
    }

    radioBtn.addEventListener('click', function () {
        currentVideoIndex = 0;
        playNextSong();
    });
});
</script>

<?php include 'includes/footer.php'; ?>
