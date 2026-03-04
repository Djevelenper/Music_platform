
<?php include 'includes/header.php'; ?>
<form action="login_process.php" method="POST">
    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" placeholder="Unesite e-mail" required>

    <label for="password">Lozinka:</label>
    <input type="password" id="password" name="password" placeholder="Unesite lozinku" required>

    <button type="submit">Prijava</button>
</form>
<p>Nemate nalog? <a href="register.php">Registruj se</a></p>
<?php include 'includes/footer.php'; ?>

