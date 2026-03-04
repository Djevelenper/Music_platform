<?php include 'includes/header.php'; ?>
<form action="register_process.php" method="POST">
    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" placeholder="Unesite e-mail" required>

    <label for="password">Lozinka:</label>
    <input type="password" id="password" name="password" placeholder="Unesite lozinku" required>

    <button type="submit">Registracija</button>
</form>
<?php include 'includes/footer.php'; ?>


