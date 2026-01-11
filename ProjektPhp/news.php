<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
  <link rel="icon" type="image/x-icon" href="favicon.ico">

  <meta charset="UTF-8">
  <title>Vijesti</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Vijesti</h1>
</header>

<?php include 'nav.php'; ?>

<main>
<?php
// Provjeri da li baza sadrži vijesti, ako ne, dodaj minimalne tri vijesti
$stmt = $pdo->query("SELECT COUNT(*) as count FROM news");
$count = $stmt->fetch()['count'];
if ($count == 0) {
    $pdo->exec("INSERT INTO news (title, content, image) VALUES
    ('Svjetski dan okoliša', 'Danas se obilježava Svjetski dan okoliša. Razne organizacije i škole širom svijeta promoviraju održive navike i ekološke inicijative.', 'images/vijest1.jpg'),
    ('Recikliranje', 'Recikliranje je ključna praksa u smanjenju otpada i očuvanju okoliša. Svaka osoba može doprinijeti pravilnim odlaganjem i razdvajanjem otpada.', 'images/vijest2.jpg'),
    ('Aktivizam za očuvanje okoliša', 'Mnogi lokalni aktivisti i volonteri sudjeluju u akcijama čišćenja parkova, rijeka i plaža kako bi očuvali prirodu i educirali zajednicu.', 'images/vijest3.jpg')");
}

// Dohvati vijesti iz baze
$stmt = $pdo->query("SELECT * FROM news ORDER BY id DESC");
while ($row = $stmt->fetch()) {
    echo "<article>";
    echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
    if (!empty($row['image'])) {
        echo "<figure>";
        echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Vijest'>";
        echo "<figcaption>" . htmlspecialchars($row['title']) . "</figcaption>";
        echo "</figure>";
    }
    echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
    echo "</article>";
}
?>
</main>

<footer>
  <p>&copy; 2026</p>
</footer>

</body>
</html>
