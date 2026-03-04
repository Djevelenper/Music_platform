<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

// Proveravamo da li je korisnik prijavljen
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Dohvatamo trenutne podatke korisnika
$stmt = $pdo->prepare("SELECT username, avatar FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<h2>Uredi profil</h2>
<form action="profile_update.php" method="POST" enctype="multipart/form-data">
    <label for="username">Korisničko ime:</label>
    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
    
    <label for="avatar">Profilna slika:</label>
    <input type="file" id="avatar" name="avatar" accept="image/*">
    
    <?php if ($user['avatar']): ?>
        <p>Trenutna slika:</p>
        <img src="uploads/<?= htmlspecialchars($user['avatar']) ?>" width="100" alt="Profilna slika">
    <?php endif; ?>
    
    <button type="submit">Sačuvaj izmene</button>
</form>

<?php include 'includes/footer.php'; ?>
