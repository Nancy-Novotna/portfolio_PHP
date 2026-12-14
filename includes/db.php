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
;
function pripojDatabazi(array $config): PDO
{
    $config = new PDO(
        'mysql:host=localhost;dbname=maturita;charset=utf8mb4',
        'maturita',
        'maturita',

        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // chyba = výjimka (výchozí od PHP 8)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // řádek = asociativní pole
        ]
    );
    return $config;
}
;
function proved(PDO $db, string $sql, array $parametry = []): PDOStatement
{
    $dotaz = $db->prepare($sql);
    $dotaz->execute($parametry);
    return $dotaz;
}
function vyberRadky(PDO $db, string $sql, array $parametry = []): array
{
    return proved($db, $sql, $parametry)->fetchAll();
}
