<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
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

    <h1>GAME</h1>
    <div><?php vyberRadky($db, "SELECT `games`.`title`, `genre`.`type` FROM `games`, `genre`,`filter_genre` WHERE `filter_genre`.`id_game`=games.id_game AND filter_genre.id_genre=genre.id_genre;", []) ?></div>

    <?php

    $sql = "SELECT `games`.`title`, `genre`.`type` FROM `games`, `genre`,`filter_genre` WHERE `filter_genre`.`id_game`=games.id_game AND filter_genre.id_genre=genre.id_genre;";
    $results = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($results);

    if ($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($results)) { ?>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm w-[400px]">
                <?php echo $row['type'] . " "; ?>
            </div>
        <?php }
    }


    ?>
</body>

</html>