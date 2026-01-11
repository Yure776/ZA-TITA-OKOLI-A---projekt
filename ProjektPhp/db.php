<?php
// Kreiranje PDO konekcije
$pdo = new PDO('sqlite:news.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// --- TABLICA VIJESTI ---
$pdo->exec("CREATE TABLE IF NOT EXISTS news (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    image TEXT
)");

// --- TABLICA PORUKE S CONTACT FORME ---
$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ime TEXT NOT NULL,
    prezime TEXT NOT NULL,
    email TEXT NOT NULL,
    drzava TEXT,
    newsletter TEXT,
    poruka TEXT NOT NULL,
    datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// --- TABLICA KORISNIKA (za login/registraciju) ---
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ime TEXT NOT NULL,
    prezime TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
)");
