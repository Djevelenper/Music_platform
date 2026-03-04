<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    die("ID pesme nije naveden.");
}

$video_id = $_GET['id'];

// Dohvati podatke o pesmi
$query = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
$query->execute([$video_id]);
$video = $query->fetch(PDO::FETCH_ASSOC); // Fetch kao asocijativni niz

// Proveri da li pesma postoji
if (!$video) {
    die("Pesma ne postoji.");
}

// Ako je forma poslata, ažuriraj podatke u bazi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_title = $_POST['title'] ?? '';
    $new_price = $_POST['price'] ?? '';
    $new_author = $_POST['author'] ?? '';
    $new_composer = $_POST['composer'] ?? '';
    $new_arrangement = $_POST['arrangement'] ?? '';
    $new_lyrics = $_POST['lyrics'] ?? '';

    $update_query = $pdo->prepare("UPDATE videos SET title = ?, price = ?, author = ?, composer = ?, arrangement = ?, lyrics = ? WHERE id = ?");
    $update_query->execute([$new_title, $new_price, $new_author, $new_composer, $new_arrangement, $new_lyrics, $video_id]);

    echo "<p style='color:green;'>Pesma uspešno izmenjena!</p>";
    header("Refresh: 1; url=mojastranica.php"); // Preusmeravanje nakon 1 sekunde
    exit();
}

// Provera da li postoji video pre prikaza
$video_file = $video['video'] ?? 'Nema video zapisa';
?>

<h2>Izmeni pesmu</h2>
<form action="" method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($video['title'] ?? '') ?>" required>
    <input type="number" name="price" value="<?= htmlspecialchars($video['price'] ?? '') ?>" required>
    <input type="text" name="author" value="<?= htmlspecialchars($video['author'] ?? '') ?>" required>
    <input type="text" name="composer" value="<?= htmlspecialchars($video['composer'] ?? '') ?>" required>
    <input type="text" name="arrangement" value="<?= htmlspecialchars($video['arrangement'] ?? '') ?>" required>
    <textarea name="lyrics" required><?= htmlspecialchars($video['lyrics'] ?? '') ?></textarea>
    
    <p><strong>Trenutni video:</strong> <?= htmlspecialchars($video_file) ?></p>
    <small>(Video fajl se ne može promeniti. Ako želiš novi, obriši i dodaj pesmu ponovo.)</small>

    <button type="submit">Sačuvaj izmene</button>
</form>

<a href="mojastranica.php">Nazad na listu pesama</a>

<?php include 'includes/footer.php'; ?>
