<?php
include "../../config/dataBase.php";
global $dataBaseConnection;
session_start();
if(isset($_SESSION["login"])):
    include '../../config/dataBase.php';

    if(isset($_POST["email"])){
        
        //Récupération des modifications
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $email = $_POST["email"];
        $adresse = $_POST["adresse"];
        $telephone = $_POST["telephone"];
        $id_users = $_SESSION["id_utilisateur"];

        if(isset($id_users)){
            //Requète sql pour mettre à jour l'utilisateur
            $sqlModifUserInfo = "UPDATE utilisateur SET nom = '$nom', prenom = '$prenom', email = '$email', adresse = '$adresse'
            WHERE id_users = $id_users";
            $modifUserInfo = mysqli_query($dataBaseConnection, $sqlModifUserInfo);
        }
        
        if(isset($modifUserInfo)){
            //Récupération de la mise à jour de l'utilisateur
            $sqlNewUserInfo = "SELECT * FROM utilisateur WHERE id_utilisateur = $id_users";
            $newUserInfo = mysqli_query($dataBaseConnection, $sqlNewUserInfo);

            //insertion dans un tableau
            $user = mysqli_fetch_assoc($newUserInfo);
            
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["prenom"] = $user["prenom"];
            $_SESSION["email"] = $user["email"];
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../../includes/header.php"; ?>
    <title>Profil Utilisateur</title>
</head>
<body>
    <?php include "../../includes/navbar.php"; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Visuel du profil -->
            <div class="col-12 col-md-8 offset-md-2 shadow-sm rounded p-2">
                <!-- Profil -->
                <div class="d-flex flex-wrap gap-3">
                    <div class="border col-12 col-sm-3 rounded-circle p-0"><img style="width: 100%;" class="rounded-circle shadow" src="../../assets/images/default-avatar-profile-icon.jpg" alt="Photo de Profil"></div>
                    <div class="border-dark flex-grow p-5">
                        <h1 class=""><?php echo $_SESSION["nom"].' '.$_SESSION["prenom"] ; ?></h1>
                        <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        <span class="border rounded-2 p-1"><i class="fa-solid fa-envelope"></i> <?php echo $_SESSION["email"] ?></span>
                    </div>
                </div>
                <!-- Statistique -->
                <div class="d-flex justify-content-around flex-wrap my-3 w-100">
                    <div class="border text-center p-2 flex-grow-1 m-1">
                        <label class="fw-bold">12</label><p>Annonces Actives</p>
                    </div>
                    <div class="border text-center p-2 flex-grow-1 m-1">
                        <label class="fw-bold">12</label><p>Vente Réalisé</p>
                    </div>
                    <div class="border text-center p-2 flex-grow-1 m-1">
                        <label class="fw-bold">12</label><p>Achat éffectué</p>
                    </div>
                    <div class="border text-center p-2 flex-grow-1 m-1">
                        <label class="fw-bold">12</label><p>Evaluation</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modification du profil -->
        <div class="row">
            <div class="col-12 col-md-8 offset-md-2 my-5 shadow-sm rounded p-3 p-md-5">
                <div class="border text-center mb-4 py-4">
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="#infoP" class="btn btn-outline-secondary btn-sm">Informations Personnelles</a>
                        <a href="#mesannonces" class="btn btn-outline-secondary btn-sm">Mes Annonces</a>
                        <a href="#mesfavoris" class="btn btn-outline-secondary btn-sm">Mes favoris</a>
                        <a href="#messages" class="btn btn-outline-secondary btn-sm">Messagerie</a>
                        <a href="#securiter" class="btn btn-outline-secondary btn-sm">Sécurité</a>
                    </div>
                </div>
                <div class="border py-4">
                    <h1 class="ms-4" id="infoP">Information Personnelles</h1>
                    <form action="profil.php" method="POST" class="p-4">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="Nom" class="form-label">Votre nom</label>
                                <input class="form-control" type="text" id="Nom" name="nom" placeholder="<?php echo $_SESSION["nom"]; ?>">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="Prenom" class="form-label">Votre prenom</label>
                                <input class="form-control" type="text" id="Prenom" name="prenom" placeholder="<?php echo $_SESSION["prenom"]; ?>">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="Mail" class="form-label">Adresse email</label>
                                <input class="form-control" type="email" id="Mail" name="email" placeholder="<?php echo $_SESSION["email"]; ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="Bio" class="form-label">Biographie</label>
                                <textarea class="form-control" id="Bio" rows="4"></textarea>
                            </div>
                            <div class="col m-auto">
                                <button type="submit" class="btn btn-outline-secondary col-5 float-start">Modifier</button>
                                <button type="reset" class="btn btn-outline-warning col-5 float-end">Annuler</button>
                            </div>
                        </div>
                    </form>
                </div>
                <hr>
                <div class="border py-4" id="mesfavoris">
                    <h2>Mes Quiz favoris</h2>
                    <div></div>
                </div>
                <hr>
                <div class="border py-4" id="securiter">
                    <h2>Sécurité</h2>
                    <div class="list-group">
                        <button type="button" class="list-group-item list-group-item-action">Modifier mots de passe</button>
                        <button type="button" class="list-group-item list-group-item-action">Double authentification</button>
                        <a href="http://10.5.22.194/projet-DevWeb/logout.php" class="list-group-item list-group-item-action">Déconnexion</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
<?php endif; ?>