<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Nevažeći ID.";
    exit;
}

$video_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
$stmt->execute([$video_id]);
$video = $stmt->fetch();

if (!$video) {
    echo "Video nije pronađen.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($video['title']) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($video['title']) ?></h1>

    <video width="640" height="360" controls>
        <source src="<?= (str_starts_with($video['video_path'], 'uploads/') 
            ? htmlspecialchars($video['video_path']) 
            : 'uploads/videos/' . htmlspecialchars($video['video_path'])) ?>" type="video/mp4">
        Tvoj pretraživač ne podržava video tag.
    </video>

    <p>Cena: <?= number_format($video['price'], 2) ?> €</p>
    <p>Pregledi: <?= $video['views'] ?></p>
    <p>Žanrovi: <?= htmlspecialchars(implode(', ', array_map('trim', explode(',', $video['genres'])))) ?></p>
    <p>Autor: <?= htmlspecialchars($video['username']) ?></p>

    <a href="index.php">← Nazad</a>
</body>
</html>

