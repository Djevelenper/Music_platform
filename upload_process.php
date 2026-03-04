<?php
include 'includes/db.php';
include 'includes/header.php';
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=music_platform", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Uzimanje vrednosti iz forme
    $title = $_POST['title'] ?? '';
    $price = $_POST['price'] ?? '';
    $author = $_POST['author'] ?? '';
    $lyrics = $_POST['lyrics'] ?? '';
    $user_id = $_SESSION['user_id'];

    // Konvertuj genres u JSON format
    $genres = isset($_POST["genres"]) ? json_encode($_POST["genres"]) : null;

    // Provera da li su svi podaci uneseni
    if (isset($_POST['submit_text'])) {
        if ($title && $price && $author && $lyrics) {
            try {
                // Priprema SQL upita
                $stmt = $pdo->prepare("INSERT INTO lyrics (user_id, title, price, author, lyrics, genres) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $title, $price, $author, $lyrics, $genres]);

                // Preusmeravanje na stranicu sa tekstovima
                header("Location: tekstovi.php");
                exit;
            } catch (PDOException $e) {
                // Prikazivanje greške u SQL upitu
                echo "Greška u SQL upitu: " . $e->getMessage();
            }
        } else {
            // Ako neka polja nisu popunjena
            echo "Greška: Sva polja moraju biti popunjena!";
        }
    } else {
        // Kod za dodavanje pesme sa videom
        $composer = $_POST['composer'] ?? '';
        $arrangement = $_POST['arrangement'] ?? '';
        $file_name = $_FILES['video']['name']; 
        $video_path = 'uploads/' . basename($file_name);

        if ($title && $price && $author && $composer && $arrangement && $lyrics) {
            move_uploaded_file($_FILES['video']['tmp_name'], $video_path);
            
            $stmt = $pdo->prepare("INSERT INTO videos (user_id, title, price, author, composer, arrangement, lyrics, genres, video_path, views) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$user_id, $title, $price, $author, $composer, $arrangement, $lyrics, $genres, $video_path]);
            
            header("Location: mojastranica.php");
            exit;
        } else {
            echo "Greška: Sva polja moraju biti popunjena!";
        }
    }
}


var_dump($_POST);
?>
