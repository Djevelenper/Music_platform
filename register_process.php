<?php
include 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Provera da li su polja prazna
    if (empty($email) || empty($password)) {
        echo "Molimo unesite e-mail i lozinku.";
        exit;
    }

    // Provera da li e-mail već postoji u bazi
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "Ovaj e-mail je već registrovan.";
        exit;
    }

    // Hash lozinke i unos u bazu
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->execute([$email, $hashedPassword]);

    header("Location: login.php");
    exit;
}
?>


