<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';

$config = require __DIR__ . '/includes/config.php';
$db = pripojDatabazi($config);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Title</title>
</head>

<body>
    <header>
        <input type="button" value="Back" onclick="location.href='games.php'" />
    </header>

    <h1><?php
    htmlspecialchars($hra['title']);

    ?></h1>

    <?php

    $sql = "SELECT `games`.`title`, `genre`.`type` FROM `games`, `genre`,`filter_genre` WHERE `filter_genre`.`id_game`=games.id_game AND filter_genre.id_genre=genre.id_genre;";
    // $hry = vyberRadky($db, $sql, ['title' => 'In Sink']);
    $genre = vyberRadky($db, $sql);
    $id_game = "SELECT games.id_game FROM games";
    $id_genre = "SELECT genre.id_genre FROM genre";
    $filter_genreGenre = "SELECT filter_genre.id_game FROM filter_genre";
    $filter_genreGame = "SELECT filter_genre.id_genre FROM filter_genre";

    if ($filter_genreGame === $id_game && $filter_genreGenre === $id_genre) {
        foreach ($genre as $genres)
            echo '<tr>
        <td> 
        <div>' . $genres['type'] . ' <br> </td>
        </div>
        </tr>';
    }

    ?>
</body>

</html>