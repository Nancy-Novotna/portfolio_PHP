<?php

if ($_SERVER['SERVER_NAME'] === 'localhost') {
    // Lokální databáze
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'portfolio';
}

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Chyba připojení k databázi: " . mysqli_connect_error());
}