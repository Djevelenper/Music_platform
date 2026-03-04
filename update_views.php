<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id'])) {
    $videoId = $_GET['id'];
    $userIp = $_SERVER['REMOTE_ADDR']; // IP korisnika
    $currentTime = time();

    // Inicijalizacija sesije ako ne postoji
    if (!isset($_SESSION['viewed_videos'])) {
        $_SESSION['viewed_videos'] = [];
    }

    // Provera da li je korisnik već gledao video u poslednjih 30 minuta
    if (isset($_SESSION['viewed_videos'][$videoId])) {
        $lastViewedTime = $_SESSION['viewed_videos'][$videoId];

        if (($currentTime - $lastViewedTime) < 900) { // 900 sekundi = 15 minuta
            echo json_encode(['success' => false, 'message' => 'Video je već pregledan nedavno']);
            exit;
        }
    }

    // Ažuriranje pregleda u bazi
    $stmt = $pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?");
    $stmt->execute([$videoId]);

    // Čuvanje u sesiji da sprečimo višestruko povećanje
    $_SESSION['viewed_videos'][$videoId] = $currentTime;

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Nema ID-a videa']);
}
?>


