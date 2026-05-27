<?php
include "config/dataBase.php";

session_start();

if(isset($_SESSION['login'])){
    $login = $_SESSION["login"];
    $userPrenom = $_SESSION["prenom"];
}

function recupTheme(){
    global $dataBaseConnection;

    $recupThemeSQL = mysqli_prepare($dataBaseConnection,"SELECT distinct theme, id_question from question order by RAND() asc limit 6");
    mysqli_stmt_execute($recupThemeSQL);
    $recupTheme = mysqli_stmt_get_result($recupThemeSQL);
    return mysqli_fetch_all($recupTheme, MYSQLI_ASSOC);
}

$theme = recupTheme();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "includes/header.php"; ?>
    <title>QuizGalaxy • Page d'accueil</title>
</head>
<body>
    <?php include "includes/navbar.php"; ?>

    <div class="container border">

        <!-- Presentation QG -->
        <section class="d-grid col-9 m-auto p-3">
            <h3 class="ms-5">Bonjour <?php echo $userPrenom ?? "et bien venu sur QuizGalaxy" ?></h3>
            <div class="overflow-hidden m-auto col p-3">
                <img src="" alt="LogoQG">
                <h5 class="text-center">QuizGalaxy</h5>
                <p class="m-auto">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p><br>
                <?php if(isset($login) && $login): ?>
                    <h5 class="text-center">Prêt à tester vos connaissances ?</h5>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                    <div class="text-center">
                        <a href="pages/quiz/categorie.php" class="btn btn-primary text-decoration-none">Commencer un Quiz</a>
                        <a href="pages/quiz/catgorieQuiz.php" class="btn btn-secondary">Découvrire les catégories</a>
                    </div>
                <?php else: ?>
                    <div class="text-center">
                        <a href="pages/auth/register.php" class="btn btn-success">S'inscrire</a>
                        <a href="pages/auth/login.php" class="btn btn-primary">Se connecter</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- Quiz -->
        <section class="row col-9 m-auto">
            <?php foreach($theme as $themes): ?>
            <div class="col-md-6 col-lg-4 mb-3 p-2">
                <div class="card shadow h-100">
                    <div class="card-header">
                        <?php echo $themes["theme"]; ?>
                    </div>
                    <div class="card-body">
                        <p>Teste tes connaissances en "<?php echo $themes["theme"]; ?>" et vois jusqu'où tu peux aller</p>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <a href="pages/quiz/viewQuiz.php?theme=<?php echo $themes["theme"]; ?>" class="btn btn-primary btn-sm float-start">Commencer le quiz</a>
                        
                        <form action="pages/user/mes-favoris.php" method="POST">
                            <input type="hidden" name="id_question" value="<?php echo $themes['id_question']; ?>">
                            <button class="btn btn-danger btn-sm float-end favoris-badge" type="submit" id="favoris-<?php echo ""; ?>">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </section>
        
        <!-- Presentation Quiz catégoire -->
        <section class="d-grid col-9 m-auto p-3">
            <span class="m-auto">
                <h5 class="mt-3 text-center">Explorez nos catégories</h5>
                <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </span>
            <div class="homeCategories gap-3">
                <div class="block gap-3">
                    <span class="row-6 border Element btn">⚽ Sport</span>
                    <span class="row-6 border Element btn">🎬 Cinéma</span>
                    <span class="row-6 border Element btn">🎵 Musique</span>
                    <span class="row-6 border Element btn">💻 Technologie</span>
                    <span class="row-6 border Element btn">🌍 Culture générale</span>
                    <span class="row-6 border Element btn">📜 Histoire</span>
                    <span class="row-6 border Element btn">🔬 Sciences</span>
                    <span class="row-6 border Element btn">🗺️ Géographie</span>
                </div>
                <div class="block gap-3">
                    <span class="row-6 border Element btn">⚽ Sport</span>
                    <span class="row-6 border Element btn">🎬 Cinéma</span>
                    <span class="row-6 border Element btn">🎵 Musique</span>
                    <span class="row-6 border Element btn">💻 Technologie</span>
                    <span class="row-6 border Element btn">🌍 Culture générale</span>
                    <span class="row-6 border Element btn">📜 Histoire</span>
                    <span class="row-6 border Element btn">🔬 Sciences</span>
                    <span class="row-6 border Element btn">🗺️ Géographie</span>
                </div>
            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
</body>
</html>
