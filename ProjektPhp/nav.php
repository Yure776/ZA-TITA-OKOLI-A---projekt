<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
  <ul class="nav-menu">
    <li><a href="index.php">Početna</a></li>
    <li><a href="news.php">Vijesti</a></li>
    <li><a href="gallery.php">Galerija</a></li>
    <li><a href="about.php">O nama</a></li>
    <li><a href="contact.php">Kontakt</a></li>
    <li><a href="register.php">Registracija</a></li>
    <li><a href="login.php">Prijava</a></li>
    <?php if (isset($_SESSION['username'])): ?>
        <li><a href="admin.php">Admin</a></li>
        <li><a href="logout.php">Odjava (<?php echo $_SESSION['username']; ?>)</a></li>
    <?php endif; ?>
  </ul>
</nav>
