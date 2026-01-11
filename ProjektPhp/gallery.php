<?php include 'nav.php'; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
  <link rel="icon" type="image/x-icon" href="favicon.ico">

  <meta charset="UTF-8">
  <title>Galerija</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Galerija</h1>
</header>

<main>
  <div class="gallery">
    <?php
    // Lista 3 slike
    $slike = [
      "images/galerija1.jpg",
      "images/galerija2.jpg",
      "images/galerija3.jpg"
    ];

    foreach($slike as $src){
        echo "<figure class='gallery-item'>";
        echo "<img src='".$src."' alt='Galerija'>";
        echo "</figure>";
    }
    ?>
  </div>
</main>

<footer>
  <p>&copy; 2026</p>
</footer>

</body>
</html>
