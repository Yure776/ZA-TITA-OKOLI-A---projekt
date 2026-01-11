<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// Brisanje vijesti
if(isset($_GET['delete_news'])){
    $stmt = $pdo->prepare("DELETE FROM news WHERE id=?");
    $stmt->execute([$_GET['delete_news']]);
}

// Brisanje poruke
if(isset($_GET['delete_msg'])){
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id=?");
    $stmt->execute([$_GET['delete_msg']]);
}

// Dodavanje vijesti
if(isset($_POST['add_news'])){
    $stmt = $pdo->prepare("INSERT INTO news (title, content, image) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['content'], $_POST['image']]);
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
  <link rel="icon" type="image/x-icon" href="favicon.ico">

    <meta charset="UTF-8">
    <title>Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Admin sučelje</h1>
</header>

<?php include 'nav.php'; ?>

<main>

<h2>Dodaj vijest</h2>
<form method="post">
    <input type="text" name="title" placeholder="Naslov" required>
    <textarea name="content" placeholder="Tekst" required></textarea>
    <input type="text" name="image" placeholder="Putanja do slike">
    <button type="submit" name="add_news">Dodaj</button>
</form>

<h2>Vijesti</h2>
<?php
foreach($pdo->query("SELECT * FROM news ORDER BY id DESC") as $n){
    echo "<article>";
    echo "<h3>{$n['title']}</h3>";
    echo "<p>{$n['content']}</p>";
    if($n['image']) echo "<img src='{$n['image']}' width='200'>";
    echo "<br><a href='admin.php?delete_news={$n['id']}'>Obriši</a>";
    echo "</article><hr>";
}
?>

<h2>Kontakt poruke</h2>
<table border="1" width="100%">
<tr>
    <th>Ime</th>
    <th>Email</th>
    <th>Poruka</th>
    <th>Akcija</th>
</tr>
<?php
foreach($pdo->query("SELECT * FROM messages ORDER BY datum DESC") as $m){
    echo "<tr>";
    echo "<td>{$m['ime']} {$m['prezime']}</td>";
    echo "<td>{$m['email']}</td>";
    echo "<td>{$m['poruka']}</td>";
    echo "<td><a href='admin.php?delete_msg={$m['id']}'>Obriši</a></td>";
    echo "</tr>";
}
?>
</table>

</main>

<footer>
    <p>&copy; 2026</p>
</footer>

</body>
</html>
