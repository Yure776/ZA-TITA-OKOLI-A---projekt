<?php
include 'db.php';
session_start();
$message = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['username'] = $user['username'];
        header("Location: index.php"); // ide na početnu nakon prijave
        exit;
    } else {
        $message = "Krivo korisničko ime ili lozinka!";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">

<meta charset="UTF-8">
<title>Prijava</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main>
  <h1>Prijava</h1>
  <p style="color:red; text-align:center;"><?php echo $message; ?></p>
  
  <form method="post" class="form-container">
    <input type="text" name="username" placeholder="Korisničko ime" required>
    <input type="password" name="password" placeholder="Lozinka" required>
    <button type="submit" name="login">Prijavi se</button>
  </form>
</main>

<footer>
<p>&copy; 2026</p>
</footer>
</body>
</html>
