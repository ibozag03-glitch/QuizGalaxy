<?php
include "../../config/dataBase.php";
global $dataBaseConnection;
session_start();
if(isset($_SESSION["login"])):
include '../../includes/header.php';

$userId = $_SESSION["id_utilisateur"];

//Insertion de l'annonce dans la table des favoris
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["id_question"])){

    //Récupération de l'id de l'utilisateur et l'id de l'annonce ajouté au favoris
    $id_question = $_POST["id_question"];

    //Requète d'insertion dans la table favoris
    $sqlInsertionFavoris = "INSERT IGNORE INTO favoris (id_utilisateur, id_question) VALUES ($userId, $id_question)";
    mysqli_query($dataBaseConnection, $sqlInsertionFavoris);
}

//Suppression de l'annonce de la table des favoris
if(isset($_GET["id_question"])){

    $id_question = $_GET["id_question"];
    $sqlDeleteFavoris = "DELETE FROM favoris WHERE id_question = $id_question AND id_utilisateur = $userId";
    mysqli_query($dataBaseConnection, $sqlDeleteFavoris);
}

//Récupration du quiz selon l'utilisateur qui demande l'ajout
$sqlRecuperationFavoris = "SELECT distinct Q.id_question, Q.theme FROM favoris f 
    JOIN question Q ON f.id_question = Q.id_question JOIN utilisateur u ON f.id_utilisateur = u.id_utilisateur WHERE u.id_utilisateur = $userId";
$resultRecuperationFavoris = mysqli_query($dataBaseConnection, $sqlRecuperationFavoris);
$allFavoris = mysqli_fetch_all($resultRecuperationFavoris, MYSQLI_ASSOC);

// Recherche dans les favoris
$search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
$favoris = $allFavoris;

if ($search !== '') {
    $favoris = array_filter($allFavoris, function($question) use ($search) {
        return stripos($question['theme'], $search) !== false;
    });
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../../includes/header.php"; ?>
    <title>QuizGalaxy • Mes Quiz Favoris</title>
</head>
<body>
    <?php include "../../includes/navbar.php"; ?>
    
    <div class="container p-5">
        
        <div class="mb-4">
            <h1>Mes Quiz Favoris</h1>
            <p>Contenu à ajouter</p>
        </div>
    
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
            <form method="GET" action="mes-favoris.php" class="flex-grow-1 col d-flex gap-3">
                <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? '') ?>" class="form-control rounded-pill" placeholder="🔍 Rechercher dans mes favoris...">
                <button class="btn btn-outline-success rounded-pill" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button> 
            </form>
            <!-- <a href="../annonces/create.php" class="btn btn-dark rounded-pill px-4">+ Publier une annonce</a> -->
        </div>

        <div class="row g-4">
            <?php if (count($favoris) > 0): ?>
                <?php foreach($favoris as $themes): ?>
            <div class="col-md-6 col-lg-4 mb-3 p-2">
                <div class="card shadow h-100">
                    <div class="card-header">
                        <?php echo $themes["theme"]; ?>
                    </div>
                    <div class="card-body">
                        <p>Teste tes connaissances en "<?php echo $themes["theme"]; ?>" et vois jusqu'où tu peux aller</p>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <a href="../quiz/viewQuiz.php?theme=<?php echo $themes["theme"]; ?>" class="btn btn-primary btn-sm float-start">Commencer le quiz</a>
                        <a href="mes-favoris.php?id_question=<?php echo $themes['id_question']; ?>" class="btn btn-sm btn-outline-danger float-end">Retirer</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
                <p>Vous n'avez aucun favori.</p>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>
<?php endif; ?>