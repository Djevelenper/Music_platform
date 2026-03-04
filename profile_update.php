<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = trim($_POST['username']);
$upload_dir = 'uploads/';
$avatar = '';

// Provera da li je korisnik uneo korisničko ime
if (empty($username)) {
    $_SESSION['error'] = "Korisničko ime ne može biti prazno.";
    header("Location: profile_edit.php");
    exit;
}

// Provera i obrada slike
if (!empty($_FILES['avatar']['name'])) {
    $file_name = basename($_FILES['avatar']['name']);
    $target_file = $upload_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Dozvoljeni formati
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($imageFileType, $allowed_types)) {
        $_SESSION['error'] = "Dozvoljeni formati su: JPG, JPEG, PNG, GIF.";
        header("Location: profile_edit.php");
        exit;
    }

    // Premesti fajl u željeni direktorijum
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
        // Ovdje sačuvaj samo naziv fajla u bazi, a ne punu putanju
        $avatar = basename($target_file);  // Samo naziv fajla
    } else {
        $_SESSION['error'] = "Greška pri otpremanju slike.";
        header("Location: profile_edit.php");
        exit;
    }
}

// Ažuriranje baze
if ($avatar) {
    $stmt = $pdo->prepare("UPDATE users SET username = ?, avatar = ? WHERE id = ?");
    $stmt->execute([$username, $avatar, $user_id]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
    $stmt->execute([$username, $user_id]);
}

$_SESSION['success'] = "Profil uspešno ažuriran!";
header("Location: profile.php");
?>
