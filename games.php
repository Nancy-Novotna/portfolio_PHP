<?php

declare(strict_types=1);

require_once 'db.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { outfit: ["Outfit", "sans-serif"] },
                    colors: {
                        brand: {
                            25: "#f2f7ff", 50: "#ecf3ff", 100: "#dde9ff", 500: "#465fff",
                            600: "#3641f5", 700: "#2a31d8"
                        }
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 2rem;
        }
    </style>
</head>

<body>
    <header>
        <input type="button" value="Home" onclick="location.href='index.php'" />
    </header>

    <h1 class="title">LIST OF GAMES</h1>
    <?php

    $sql = "SELECT * FROM games;";
    $results = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($results);

    if ($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($results)) { ?>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm w-[400px]">
                <a href="videogame.php">
                    <?php echo $row['title'] . " "; ?>
                </a>
            </div>
        <?php }
    }

    ?>
</body>

</html>