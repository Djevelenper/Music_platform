<?php
include 'includes/db.php';

if (!isset($_GET['id'])) {
    die("ID pesme nije naveden.");
}

$video_id = $_GET['id'];

// Izbriši pesmu iz baze
$query = $pdo->prepare("DELETE FROM videos WHERE id = ?");
$query->execute([$video_id]);

// Preusmeravanje nazad na listu pesama
header("Location: moje_pesme.php");
exit;

