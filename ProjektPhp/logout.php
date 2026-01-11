<?php
session_start();
session_destroy(); // briše sve podatke o prijavljenom korisniku
header("Location: index.php"); // vraća na početnu
exit;
