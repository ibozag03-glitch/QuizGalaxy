<?php
include "../../config/dataBase.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../../includes/navbar.php"; ?>
    <title>QuizGalaxy • Connexion</title>
</head>
<body>

    <div class="formulaire">
        <form action="login.php" method="POST" class="form-control">
            <h1 class="text-center my-3">Connexion</h1>
            
            <label for="Email" class="form-label">Email</label>
            <input type="email" required class="form-control" name="email" id="Email"><br>

            <label for="pwd" class="form-label">Mot de passe</label>
            <input type="password" required class="form-control" name="mdp" id="pwd"><br>

            <div>
                <input type="checkbox" name="rememberMe" id="RbrMe">
                <label for="RbrMe">Se souvenir de Moi</label>
                <a href="" class="text-decoration-none float-end">Mot de passe oublié ?</a>
            </div><br>

            <div class="text-center"><p>Vous n'avez pas de compte ? <a href="register.php" class="text-decoration-none">S'inscrire</a></p></div>
            <input type="submit" class="btn btn-outline-primary col-6 m-auto d-grid my-3" value="Se connecter">
        </form>
    </div>

</body>
</html>
