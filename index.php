<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nav = !empty($_SESSION['connected']);
$logo = './images/logo/NightLife.png';
?>
<!DOCTYPE html>
<html lang="fr-BE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightLife — Projet de fin de Prefot</title>

    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>

    <!-- Chargement des icônes Material Icons -->
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="./css/index.css">
</head>

<body>
    <nav class="<?= $nav ? 'connected' : 'not_connected' ?>">
        <a href="index.php" class="brand">
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo NightLife">
        </a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">Debug</a></li>
            <li><a href="#">RESET</a></li>
            <?php if ($nav): ?>
                <li><a href="#">Nelson drop</a></li>
                <li><a href="./NightLife/logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
        div id="menuToggle">
        <input id="checkbox" type="checkbox">
        <label class="toggle-burger" for="checkbox">
            <div class="bar bar--top"></div>
            <div class="bar bar--middle"></div>
            <div class="bar bar--bottom"></div>
        </label>
        </div>
    </nav>

    <main>
        <h1>Choissez votre projet</h1>
        <div class="les-Cards">
            <div class="container-card-gauche">
                <div class="card-gauche">
                    <img src="./images/logo/NightLife-app-de-la-nuits.png" alt="">
                    <a href="./NightLife/index.php"></a>
                    <ul class="nightlife">
                        <a class="button-nightlife" href="./NightLife/index.php">click to see the project</a>
                        <div class="rotation"></div>
                    </ul>

                </div>
            </div>

            <div class="container-card-gauche">
                <div class="card-gauche">
                    <img src="./images/logo/Calculator.png" alt="">
                    <a href="./Calculatrice/index.php"></a>
                    <ul class="calculator">
                        <a class="button-calculator" href="./Calculatrice/">click to see the project</a>
                        <div class="rotation"></div>

                    </ul>
                </div>
            </div>
        </div>
    </main>

    <script src="./Javascript/NightLife/nav.js"></script>
</body>

</html>