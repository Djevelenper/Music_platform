<?php 
session_start();
include __DIR__ . '/includes/db.php';

include 'includes/header.php';

?>
<h2>Moje pesme</h2>
<?php
$user_id = $_SESSION['user_id'];
$query = $pdo->prepare("SELECT * FROM videos WHERE user_id = ?");
$query->execute([$user_id]);
$videos = $query->fetchAll();
foreach ($videos as $video):
?>
    <div>
        <h3><?= htmlspecialchars($video['title']) ?></h3>
        <a href="edit.php?id=<?= $video['id'] ?>">Izmeni</a>
        <a href="delete.php?id=<?= $video['id'] ?>">Obriši</a>
    </div>
<?php endforeach; ?>
<?php include 'includes/footer.php'; ?>     <?php include 'includes/header.php'; ?>
<form action="upload_process.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Naziv pesme" required>
    <input type="number" name="price" placeholder="Cena" required>
    <input type="text" name="author" placeholder="Tekstopisac" required>
    <input type="text" name="composer" placeholder="Kompozitor" required>
    <input type="text" name="arrangement" placeholder="Aranžman" required>
    <textarea name="lyrics" placeholder="Tekst pesme" required></textarea>
    <input type="file" name="video" accept="video/*" required>
    <button type="submit">Postavi pesmu</button>
</form>
<?php include 'includes/footer.php'; ?>
