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
            <button type="button" class="operateurs">AC</button>
            <button type="button" class="operateurs">%</button>
            <button type="button" class="operateurs">⌫</button>
            <button type="button" class="operateurs">÷</button>

            <button type="button" class="grid-numbers">7</button>
            <button type="button" class="grid-numbers">8</button>
            <button type="button" class="grid-numbers">9</button>
            <button type="button" class="operateurs">×</button>

            <button type="button" class="grid-numbers">4</button>
            <button type="button" class="grid-numbers">5</button>
            <button type="button" class="grid-numbers">6</button>
            <button type="button" class="operateurs">-</button>

            <button type="button" class="grid-numbers">1</button>
            <button type="button" class="grid-numbers">2</button>
            <button type="button" class="grid-numbers">3</button>
            <button type="button" class="operateurs">+</button>

            <button type="button" class="numbers-double-zero">00</button>
            <button type="button" class="numbers-zero">0</button>
            <button type="button" class="grid-numbers">,</button>
            <button type="button" class="operateurs egal">=</button>
        </div>
    </div>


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