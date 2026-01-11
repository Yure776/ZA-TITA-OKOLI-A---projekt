<?php
include 'db.php';
$message = "";

if(isset($_POST['register'])){
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (ime, prezime, email, username, password) VALUES (?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$ime, $prezime, $email, $username, $password]);
        $message = "Registracija uspješna! Možete se prijaviti.";
    } catch (Exception $e) {
        $message = "Korisničko ime već postoji!";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">

<meta charset="UTF-8">
<title>Registracija</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main>
  <h1>Registracija</h1>
  <p style="color:red;"><?php echo $message; ?></p>
 <form method="post" class="form-container">
    <input type="text" name="ime" placeholder="Ime" required>
    <input type="text" name="prezime" placeholder="Prezime" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="username" placeholder="Korisničko ime" required>
    <input type="password" name="password" placeholder="Lozinka" required>
    <button type="submit" name="register">Registriraj se</button>
</form>

</main>

<footer>
<p>&copy; 2026</p>
</footer>
</body>
</html>
