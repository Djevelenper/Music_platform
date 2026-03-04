<?php
session_start();
include 'includes/db.php';

if (isset($_SESSION['user_id']) && isset($_POST['video_id'])) {
    $userId = $_SESSION['user_id'];
    $videoId = $_POST['video_id'];

    // Proveri da li je video već na plejlisti
    $stmt = $pdo->prepare("SELECT 1 FROM user_playlist WHERE user_id = ? AND video_id = ?");
    $stmt->execute([$userId, $videoId]);

    if ($stmt->rowCount() == 0) {
        // Dodaj video na plejlistu
        $stmt = $pdo->prepare("INSERT INTO user_playlist (user_id, video_id) VALUES (?, ?)");
        $stmt->execute([$userId, $videoId]);
        header('Location: index.php'); // Vrati korisnika na početnu stranicu
    } else {
        echo "Video je već na vašoj plejlisti.";
    }
} else {
    echo "Morate biti prijavljeni da biste dodali video na plejlistu.";
}
?>



