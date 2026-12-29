<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Remplace par ta vérification (ex: base de données)
    if ($email === 'admin@test.com' && $pass === '1234') {
        $_SESSION['connected'] = true; // On valide la connexion
        header('Location: index'); // Redirection vers Home (vérifie le chemin si index.php est dans un autre dossier)
        exit;
    } else {
        $error = "E-mail ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr-BE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NightLife</title>
    <link rel="stylesheet" href="../css/NightLife/login.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body>

    <h1>Login</h1>
    <button class="return btn-retour" type="button" onclick="window.location.href='index.php'"">
        <i class=" bi bi-arrow-left" aria-hidden="true"></i>
    </button>

    <div class="container-form">

        <form action="" method="post">
            <label for="input_email">E-mail</label>
            <input type="email" name="email" id="input_email" required>

            <label for="input_password">Password</label>
            <input type="password" name="password" id="input_password" required>

            <hr>

            <!-- Placez le message d'erreur ici, en dessous du <hr> -->
            <p class="erreur"><?= !empty($error) ? htmlspecialchars($error) : '&nbsp;' ?></p>

            <label class="log">Login With</label>
            <a class="google"><i class="bi bi-google"></i></a>

            <button class="connexion" type="submit">Connexion</button>
        </form>


    </div>

</body>

</html>