<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nav = !empty($_SESSION['connected']);
$logo = 'images/logo/Gemini_Generated_Image_ba01d69e1474330a-Photoroom.png';
?>
<!DOCTYPE html>
<html lang="fr-BE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightLife — Projet de fin de Prefot</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../css/NightLife/index.css">
</head>

<body>
    <?php if ($nav): ?>
        <nav class="connected">
            <a href="index.php" class="brand">
                <img src="./images/logo/Gemini_Generated_Image_ba01d69e1474330a-Photoroom.png" alt="">
            </a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Debug</a></li>
                <li><a href="#">RESET</a></li>
                <li><a href="#">Nelson drop</a></li>
                <li><a href="./NightLife/logout.php">Logout</a></li>
            </ul>
        </nav>
    <?php else: ?>
        <nav class="not_connected">
            <a href="index.php" class="brand">
                <img src="./images/logo/Gemini_Generated_Image_ba01d69e1474330a-Photoroom.png" alt="">
            </a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Debug</a></li>
                <li><a href="#">RESET</a></li>
                <li><a href="./NightLife/login.php">Login</a></li>
                <li><a href="./NightLife/register.php">Register</a></li>
            </ul>
        </nav>
    <?php endif; ?>

    <script src="./Javascript/NightLife/nav.js"></script>
</body>

</html>