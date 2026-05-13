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

function emailExist(string $email){
    global $dataBaseConnection;

    $emailExistSQL = mysqli_prepare($dataBaseConnection,
    "SELECT email from utilisateur where email = ?");
    mysqli_stmt_bind_param($emailExistSQL,'s',$email);
    mysqli_stmt_execute($emailExistSQL);
    $result = mysqli_stmt_get_result($emailExistSQL);
    
    $emailExist = mysqli_fetch_assoc($result);
    
    if($emailExist && $emailExist['email'] === $email){
        return TRUE;
    }else{
        return FALSE;
    }
    
}

function checkPassword(string $mdp, string $mdp_Confirm){
    global $message;

    if(strlen($mdp) == 0 || strlen($mdp_Confirm) == 0){
        return FALSE;
    }elseif(strlen($mdp) < 8){
        return FALSE;
    }elseif($mdp !== $mdp_Confirm){
        return FALSE;
    }elseif(!(preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/i', $mdp))){
        return FALSE;
    }else{
        return password_hash($mdp, PASSWORD_DEFAULT);
    }
}

function UserInscription(string $nom, string $prenom, string $email, string $mdpHash, string $roleUtilisateur){
    global $dataBaseConnection;

    $inscriptionSQL = mysqli_prepare($dataBaseConnection,
    "INSERT into utilisateur (nom, prenom, email, mdp, role_utilisateur) values (?,?,?,?,?)");
    mysqli_stmt_bind_param($inscriptionSQL,'sssss',$nom, $prenom, $email, $mdpHash, $roleUtilisateur);
    mysqli_stmt_execute($inscriptionSQL);

    return TRUE;
}

function userInfo(string $email){
    global $dataBaseConnection;

    $userInscritSQL = mysqli_prepare($dataBaseConnection, "SELECT * from utilisateur where email = ?");
    mysqli_stmt_bind_param($userInscritSQL,'s',$email);
    mysqli_stmt_execute($userInscritSQL);
    $userInscrit = mysqli_stmt_get_result($userInscritSQL);
    $user = mysqli_fetch_assoc($userInscrit);

    if($user){
        $_SESSION['id_user'] = $user['id_utilisateur'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role_utilisateur'];
        $_SESSION['login'] = TRUE;
    }
}

$message = '';
if(isset($_POST['email']) && isset($_POST['mdp'])){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $mdp_Confirm = $_POST["mdp_Confirm"];
    $roleUtilisateur = 'user';

    if(checkEmail($email)){
        if(emailExist($email)){
            $message = "Email already exist";
        }else{
            $mdpHash = checkPassword($mdp,$mdp_Confirm);
            if($mdpHash){
                UserInscription($nom, $prenom, $email, $mdpHash, $roleUtilisateur);
                userInfo($email);
                header('location: ../../index.php');
                exit();
            }else{
                $message = "Mot de passe incorrect";
            }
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="http://localhost/QuizGalaxy/assets/css/style.css">
    <title>QuizGalaxy • Inscription</title>
</head>
<body>
    <div class="formulaire">
        <form action="register.php" method="POST" class="form-control">
            <h1 class="text-center my-3">Inscription</h1>

            <?php if($message !== ''): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif;?>

            <div class="row">
                <div class="col">
                    <label for="nom" class="form-label">Nom</label><br>
                    <input type="text" class="form-control" required name="nom" id="nom" placeholder="Jean"><br>
                </div>
                <div class="col">
                    <label for="prenom" class="form-label">Prenom</label><br>
                    <input type="text" class="form-control" required name="prenom" id="prenom" placeholder="Dupont"><br>
                </div>
            </div>

            <label for="Email" class="form-label">Email</label><br>
            <input type="email" class="form-control" required name="email" id="Email" placeholder="exemple@gmail.com"><br>
            
            <div class="row">
                <div class="col">
                    <label for="pwd" class="form-label">Mot de passe</label><br>
                    <input type="password" class="form-control" required name="mdp" id="pwd"><br>
                </div>
                <div class="col">
                    <label for="pwdConfirm" class="form-label">Confirmation mot de passe</label><br>
                    <input type="password" class="form-control" required name="mdp_Confirm" id="pwdConfirm"><br>
                </div>
                <div class="form-text" id="passwordHelpBlock">
                    Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                </div>
            </div><br>
            
            <div class="col-8 m-auto">
                <input type="checkbox" required id="OK">
                <label for="OK" class="form-label">J'accepte les termes et conditions d'utilisations</label>
                <p class="ms-4">Vous avez déjà un compte ? <a href="login.php" class="text-decoration-none">Se connecter</a></p>
            </div>
            <input type="submit" class="btn btn-outline-success col-6 m-auto d-grid my-3" value="Enregister">
        </form>
    </div>

</body>
</html>