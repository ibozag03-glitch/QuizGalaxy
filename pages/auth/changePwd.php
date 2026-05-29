<?php
include '../../config/dataBase.php';
session_start();

function checkValidEmail(string $email){
    if(preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.[a-zA-Z]{2,}$/i',$email)){
        return TRUE;
    }else{
        return FALSE;
    }
}

function checkValidPassword(string $mdp, string $mdp_Confirm){

    if(strlen($mdp) == 0){
        return FALSE;
    }elseif(strlen($mdp) < 8){
        return FALSE;
    }elseif($mdp !== $mdp_Confirm){
        return FALSE;
    }elseif(!(preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/i', $mdp))){
        return FALSE;
    }else{
        return TRUE;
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

function changePassword(string $email, string $newMdp){
    global $dataBaseConnection;

    $newMdpHash = password_hash($newMdp, PASSWORD_DEFAULT);
    $changePasswordSQL = mysqli_prepare($dataBaseConnection,
    "UPDATE utilisateur set mdp = ? where email = ?");
    mysqli_stmt_bind_param($changePasswordSQL,'ss',$newMdpHash,$email);
    mysqli_stmt_execute($changePasswordSQL);
    $changePassword = mysqli_stmt_get_result($changePasswordSQL);
    
    if($changePassword){
        return TRUE;
    }else{ 
        return FALSE;
    }
    
}

$message = '';
$emailOK = FALSE;
if(isset($_POST['email'])){

    $email = $_POST['email'];
    if(checkValidEmail($email)){

        if(emailExist($email)){

            $emailOK = TRUE;
            
        }else{
            $message = "Cette email n'existe";
        }
    }else{
        $message = "Email invalide";
    }
}

if(isset($_POST['newMdp'])){

    $email = $_POST['email'];
    $newMdp = $_POST['newMdp'];
    $newMdpConfirm = $_POST['newMdpConfirm'];
    if(checkValidPassword($newMdp,$newMdpConfirm)){

        if(changePassword($email,$newMdp)){
            
            header('location: http://localhost/QuizGalaxy/pages/auth/login.php');$message = "Mot de passe changé";
            exit();
        }
        else{
            $message = "Mot de passe non changé";
        }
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
    <title>QuizGalaxy • Mot de passe oublié</title>
</head>
<body id="Accueil">

    <?php if(!$emailOK): ?>
    <div class="formulaire">
        <form action="changePwd.php" method="POST" class="form-control">
            <a href="login.php"><i class="fa-solid fa-arrow-left"></i>Retour</a>
            <h3 class="text-center my-3">Entrer votre Email</h3>
            
            <?php if($message !== ''): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif;?>

            <input type="email" required name="email" class="form-control" placeholder="Email...">
            <input type="submit" value="Vérifier" class="btn btn-outline-success m-auto d-grid my-3">
        </form>
    </div>

    <?php elseif($emailOK): ?>
    <div class="formulaire">
        <form action="changePwd.php" method="POST" class="form-control">
            <h3 class="text-center my-3">Changez votre mot de passe</h3>
            
            <?php if($message !== ''): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif;?>

            <div class="form-text my-4" id="passwordHelpBlock">
                Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
            </div>

            <input type="hidden" name="email" value="<?php echo $email; ?>">

            <label for="newPwd" class="form-label">Nouveau mot de passe</label>
            <input type="password" required name="newMdp" id="newPwd" class="form-control" placeholder="Nouveau mot de passe..."><br>
            
            <label for="newPwdConfirm" class="form-label">Confirmer le mot de passe</label>
            <input type="password" required name="newMdpConfirm" id="newPwdConfirm" class="form-control" placeholder="Nouveau mot de passe...">
            
            <input type="submit" value="Enregistrer"  class="btn btn-outline-success m-auto d-grid my-3">
        </form>
    </div>
    <?php endif; ?>

</body>
</html>
