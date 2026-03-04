<?php
include 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $video_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO reservations (user_id, video_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $video_id]);
    
    header("Location: index.php");
    exit;
}
?>
