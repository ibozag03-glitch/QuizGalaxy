<?php
include "../../config/dataBase.php";
session_start();

if(isset($_SESSION['login'])){
    header("location: ../../index.php");
}

function checkEmail(string $email){
    if(preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.[a-zA-Z]{2,}$/i',$email)){
        return TRUE;
    }else{
        return FALSE;
    }
}

function checkPassword(string $mdp){

    if(strlen($mdp) == 0){
        return FALSE;
    }elseif(strlen($mdp) < 8){
        return FALSE;
    }elseif(!(preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/i', $mdp))){
        return FALSE;
    }else{
        return TRUE;
    }
}

function userExist(string $email, string $mdp){
    global $dataBaseConnection;

    $userExistSQL = mysqli_prepare($dataBaseConnection,
    "SELECT email, mdp from utilisateur where email = ?");
    mysqli_stmt_bind_param($userExistSQL,'s',$email);
    mysqli_stmt_execute($userExistSQL);
    $result = mysqli_stmt_get_result($userExistSQL);
    
    $userExist = mysqli_fetch_assoc($result);
    
    if($userExist){
        $pwdOk = password_verify($mdp,$userExist['mdp']);
        if($pwdOk && $userExist['email'] === $email){
            return TRUE;
        }else{
            return FALSE;
        }
    }else{
        return FALSE;
    }
    
}

function userInfo(string $email){
    global $dataBaseConnection;

    $userPresentSQL = mysqli_prepare($dataBaseConnection, "SELECT * from utilisateur where email = ?");
    mysqli_stmt_bind_param($userPresentSQL,'s',$email);
    mysqli_stmt_execute($userPresentSQL);
    $userPresent = mysqli_stmt_get_result($userPresentSQL);
    $user = mysqli_fetch_assoc($userPresent);

    if($user){
        $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role_utilisateur'];
        $_SESSION['login'] = TRUE;
    }
}

$message = '';
if(isset($_POST['email']) && isset($_POST['mdp'])){
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];

    if(checkEmail($email)){
        if(checkPassword($mdp)){
            if(userExist($email,$mdp)){
                userInfo($email);
                header('location: ../../index.php');
                exit();
            }else{
                $message = "Email ou mot de passe incorrect";
            }
        }else{
            $message = "Mot de passe invalide";
        }
    }else{
        $message = "Email Invalide";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../../includes/header.php" ?>
    <title>QuizGalaxy • Connexion</title>
</head>
<body id="Accueil">

    <div class="formulaire">
        <form action="login.php" method="POST" class="form-control">
            <a href="../../index.php" class="text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Retour</a>
            <h1 class="text-center my-3">Connexion</h1>

            <?php if($message !== ''):?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif;?>

            <label for="Email" class="form-label">Email</label>
            <input type="email" required class="form-control" name="email" id="Email"><br>

            <label for="pwd" class="form-label">Mot de passe</label>
            <input type="password" required class="form-control" name="mdp" id="pwd"><br>

            <div>
                <input type="checkbox" name="rememberMe" id="RbrMe">
                <label for="RbrMe">Se souvenir de Moi</label>
                <a href="changePwd.php" class="text-decoration-none float-end">Mot de passe oublié ?</a>
            </div><br>

            <div class="text-center"><p>Vous n'avez pas de compte ? <a href="register.php" class="text-decoration-none">S'inscrire</a></p></div>
            <input type="submit" class="btn btn-outline-primary col-6 m-auto d-grid my-3" value="Se connecter">
        </form>
    </div>

</body>
</html>
