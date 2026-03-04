<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Prošireni upit koji povlači video podatke zajedno sa korisničkim informacijama
    $stmt = $pdo->prepare("SELECT videos.*, users.username, users.avatar 
                           FROM videos
                           JOIN user_playlist ON videos.id = user_playlist.video_id
                           JOIN users ON videos.user_id = users.id
                           WHERE user_playlist.user_id = ?");
    $stmt->execute([$userId]);

    echo "<h2>Vaša plej lista</h2>";
    echo "<div class='videos'>";

    while ($video = $stmt->fetch()) {
        echo "<div class='video-item'>";
        echo "<a href='video.php?id=" . $video['id'] . "'>";
        echo "<video width='320' height='180' controls>
                <source src='" . htmlspecialchars($video['video_path']) . "' type='video/mp4'>
              </video>";
        echo "<h3>" . htmlspecialchars($video['title']) . "</h3>";
        echo "</a>";

        // Dodavanje korisničkih informacija (avatar i username)
        echo "<div class='user-info'>";
        echo "<a href='user_profile.php?id=" . htmlspecialchars($video['user_id']) . "'>";
        echo "<img class='user-avatar' src='uploads/" . htmlspecialchars($video['avatar'] ?? 'default-avatar.png') . "' width='50' height='50' alt='Korisnički Avatar'>";
        echo "</a>";
        echo "<p class='username'>" . htmlspecialchars($video['username']) . "</p>";
        echo "</div>"; // Kraj div-a sa korisničkim podacima

        echo "</div>"; // Kraj video-item
    }

    echo "</div>"; // Kraj div-a sa video-sadržajem

    // MINI PLEJER
    echo <<<HTML
    <div id="mini-player" class="hidden" style="display: none; position: fixed; bottom: 20px; right: 20px; background: #000; padding: 10px; z-index: 1000;">
        <video id="mini-video" controls style="width: 300px;"></video>
        <button id="close-mini" style="position: absolute; top: 0; right: 0; color: white; background: orange; border: none;">x</button>
    </div>
    HTML;

} else {
    echo "<p>Morate biti prijavljeni da biste videli svoju plejlistu.</p>";
}

include 'includes/footer.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const videos = document.querySelectorAll('video');
    const miniPlayer = document.getElementById('mini-player');
    const miniVideo = document.getElementById('mini-video');
    const closeMiniBtn = document.getElementById('close-mini');
    let activeVideo = null;

    // Pauziranje ostalih kada jedan krene
    videos.forEach(video => {
        video.addEventListener('play', function () {
            videos.forEach(v => {
                if (v !== video) v.pause();
            });
            activeVideo = video;
        });
    });

    // Prikaz mini plejera kada se video skroluje van vidljivog dela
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

    // Zatvaranje mini plejera i vraćanje videa
    closeMiniBtn.addEventListener('click', function () {
        miniPlayer.style.display = 'none';
        if (activeVideo) {
            activeVideo.currentTime = miniVideo.currentTime;
            activeVideo.play();
        }
        miniVideo.pause();
    });
});
</script>
