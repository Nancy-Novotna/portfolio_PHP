<?php

// if ($_SERVER['SERVER_NAME'] === 'localhost') {
//     // Lokální databáze
//     $host = 'localhost';
//     $user = 'root';
//     $password = '';
//     $database = 'portfolio';
// }

// $conn = mysqli_connect($host, $user, $password, $database);

// if (!$conn) {
//     die("Chyba připojení k databázi: " . mysqli_connect_error());
// }

// $db = new PDO(
//     'mysql:host=localhost;dbname=portfolio;charset=utf8mb4',
//     'root',
//     '',

//     [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // chyba = výjimka (výchozí od PHP 8)
//         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // řádek = asociativní pole
//         PDO::ATTR_EMULATE_PREPARES => false,                // dotaz připraví databáze, ne PHP
//     ]
// );

function pripojDatabazi(array $config): PDO
{
    $config = new PDO(
        'mysql:host=localhost;dbname=portfolio;charset=utf8mb4',
        'root',
        '',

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

function vyberHodnotu(PDO $db, string $sql, array $parametry = []): mixed {
    return proved($db, $sql, $parametry)->fetchColumn();
}