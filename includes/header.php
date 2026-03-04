
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moja Aplikacija</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1><a href="index.php">Mandarina</a></h1>
    <button class="menu-toggle" id="menu-toggle">☰</button>
    <nav id="navbar">
        <a href="index.php">Početna</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="mojastranica.php">Moja stranica</a>
            <a href="profile.php">Uredi profil</a>
            <a href="upload.php">Dodaj pesmu</a>
            <a href="playlist.php">Playlist</a>
            <a href="logout.php">Odjava</a>
        <?php else: ?>
            <a href="login.php">Prijava</a>
        <?php endif; ?>
    </nav>
</header>
     
    <script>
    
     // Dodavanje event listener-a za meni toggle
    const menuToggle = document.getElementById('menu-toggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const navbar = document.getElementById('navbar');
            navbar.classList.toggle('show'); // Dodajemo ili uklanjamo 'show' klasu
        });
    }
    </script>



