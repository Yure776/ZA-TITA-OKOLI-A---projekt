<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
  <link rel="icon" type="image/x-icon" href="favicon.ico">

    <meta charset="UTF-8">
    <title>Kontakt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Kontakt</h1>
</header>

<?php include 'nav.php'; ?>

<main>
<?php
if(isset($_POST['send'])){
    $stmt = $pdo->prepare("
        INSERT INTO messages (ime, prezime, email, drzava, newsletter, poruka)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['ime'],
        $_POST['prezime'],
        $_POST['email'],
        $_POST['drzava'],
        isset($_POST['newsletter']) ? 'Da' : 'Ne',
        $_POST['poruka']
    ]);

    echo "<p style='color:green;'>Poruka je uspješno poslana.</p>";
}
?>

<form method="post">
    <label>Ime:</label>
    <input type="text" name="ime" required>

    <label>Prezime:</label>
    <input type="text" name="prezime" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Država:</label>
    <input type="text" name="drzava" required>

    <label>
        <input type="checkbox" name="newsletter"> Želim newsletter
    </label>

    <label>Poruka:</label>
    <textarea name="poruka" required></textarea>

    <button type="submit" name="send">Pošalji</button>
</form>

<h3>Lokacija</h3>
<iframe
    src="https://www.google.com/maps?q=Zelena%20Akcija%20Zagreb&output=embed"
    width="100%"
    height="300"
    style="border:0;"
    loading="lazy">
</iframe>

</main>

<footer>
    <p>&copy; 2026</p>
</footer>

</body>
</html>
