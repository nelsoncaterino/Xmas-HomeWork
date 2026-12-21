    <!DOCTYPE html>
    <html lang="fr-BE">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="../css/NightLife/login.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>

    <body>
        <h1>Login</h1>
        <button class="return" type="button" class="btn-retour" onclick="history.back()">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
    </button>
        <div class="container-form">
            <!-- < -->
                <form action="" method="post">
                    
                    <label for="">E-mail</label>
                    <input type="email" name="email" id="input_email">
                    <label for="">Password</label>
                    <input type="password" 
                    name="passwword" id="input_password">
                    <hr>
                    <label class="log" for="">Login With</label>
                    <a class="google"><i class="bi bi-google"></i>oogle</a>

                    <button class="connexion" type="submit">Connexion</button>

                </form>
        </div>
    </body>

    </html>