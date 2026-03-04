<?php
session_start(); // Pokretanje sesije
?>

<?php include 'includes/db.php'; include 'includes/header.php'; ?>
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
<?php include 'includes/footer.php'; ?>

