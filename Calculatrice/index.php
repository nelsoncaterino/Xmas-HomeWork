<?php ?>
<!DOCTYPE html>
<html lang="fr-BE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../css/Calcul/index.css">
</head>

<body>
    <div class="rectangle">
        <!-- 1. L'écran est fermé avant les boutons -->
        <div class="ecran"></div>

        <!-- 2. Les chiffres sont au même niveau que l'écran -->
        <div class="numbers">
            <div class="grid-numbers">7</div>
            <div class="grid-numbers">8</div>
            <div class="grid-numbers">9</div>
            <div class="grid-numbers">4</div>
            <div class="grid-numbers">5</div>
            <div class="grid-numbers">6</div>
            <div class="grid-numbers">1</div>
            <div class="grid-numbers">2</div>
            <div class="grid-numbers">3</div>
            <div class="grid-numbers-zero">0</div>
        </div>

        <!-- 3. Les opérateurs sont bien à l'intérieur de .rectangle -->
        <div class="operateurs">
            <div class="operateurs">+</div>
            <div class="operateurs">-</div>
            <div class="operateurs">x</div>
            <div class="operateurs">÷</div>
            <div class="operateurs">=</div>
        </div>
    </div> <!-- Fermeture de .rectangle -->

    <!-- 
    <footer>
        <ul>
            <li><a href="">Accueil</a></li>
            <li><a href="">Devenir Membre</a></li>
            <li><a href="">Don</a></li>
            <li><a href="">Youtube</a></li>
            <li><a href="">Contact</a></li>
        </ul>
    </footer> 
    -->
    <script>
        const ecran = document.querySelector('.ecran');
        const touches = document.querySelectorAll('.grid-numbers, .grid-numbers-zero');

        touches.forEach(touche => {
            touche.addEventListener('click', () => {
                const valeur = touche.textContent;
                ecran.textContent = ecran.textContent === '0' ? valeur : ecran.textContent + valeur;
            });
        });
    </script>
</body>

</html>