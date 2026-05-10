<?php
include "../../config/dataBase.php";
session_start();

if(isset($_POST['email']) && isset($_POST['mdp'])){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $mdp_Confirm = $_POST["mdp_Confirm"];
    $roleUtilisateur = 'user';
    $dateInscription = time();

    if(strlen($mdp) < 8){
        echo"Mot de passe trop court";
    }elseif($mdp !== $mdp_Confirm){
        echo"Mot de passe différent";
    }else{
        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);
        
        $inscriptionSQL = mysqli_prepare($dataBaseConnection,"INSERT into utilisateur (nom, prenom, email, mdp, role_utilisateur, date_inscription) 
            values (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($inscriptionSQL,'sssssi',$nom, $prenom, $email, $mdpHash, $roleUtilisateur, $dateInscription);
        $inscription = mysqli_stmt_execute($inscriptionSQL);
        if($inscription){
            $userInscrit = mysqli_stmt_get_result($inscriptionSQL);
            $user = mysqli_fetch_assoc($userInscrit);

            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role_utilisateur'];
            $_SESSION['login'] = TRUE;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizGalaxy • Inscription</title>
</head>
<body>
<?php include "../../includes/navbar.php"; ?>
    <div class="formulaire">
        <form action="register.php" method="POST" class="form-control">
            <h1 class="text-center my-3">Inscription</h1>
            <div class="row">
                <div class="col">
                    <label for="nom" class="form-label">Nom</label><br>
                    <input type="text" class="form-control" required id="nom" placeholder="Jean"><br>
                </div>
                <div class="col">
                    <label for="prenom" class="form-label">Prenom</label><br>
                    <input type="text" class="form-control" required id="prenom" placeholder="Dupont"><br>
                </div>
            </div>

            <label for="Email" class="form-label">Email</label><br>
            <input type="email" class="form-control" required name="email" id="Email" placeholder="exemple@gmail.com"><br>
            
            <div class="row">
                <div class="col">
                    <label for="pwd" class="form-label">Mot de passe</label><br>
                    <input type="password" class="form-control" aria-describedby="passwordHelpBlock" required name="mdp" id="pwd"><br>
                </div>
                <div class="col">
                    <label for="pwdConfirm" class="form-label">Confirmation mot de passe</label><br>
                    <input type="password" class="form-control" aria-describedby="passwordHelpBlock" required name="mdp_Confirm" id="pwdConfirm"><br>
                </div>
                <div class="form-text" id="passwordHelpBlock">
                    Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                </div>
            </div><br>
            
            <div class="col-8 m-auto">
                <input type="radio"id="OK">
                <label for="OK" class="form-label">J'accepte les termes et conditions d'utilisations</label>
                <p class="ms-4">Vous avez déjà un compte ? <a href="login.php" class="text-decoration-none">Se connecter</a></p>
            </div>
            <input type="submit" class="btn btn-outline-success col-6 m-auto d-grid my-3" value="Enregister">
        </form>
    </div>

</body>
</html>