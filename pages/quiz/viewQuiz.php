<?php
include "../../config/dataBase.php";
?>
<?php
session_start();

/* sécurité login */

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* récupération du thème */

$theme = $_GET['theme'] ?? '';

/* sécurité simple */

if ($theme == '') {
    header("Location: categorie.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préparation Quiz</title>

    <!-- CSS global -->
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="view-page">
<?php include("../../includes/navbar.php"); ?>
<div class="vue-container">

    <div class="vue-box">

        <h1>Préparation du quiz</h1>

        <p>
            Vous venez de choisir le thème :
            <span class="vue-theme">
                <?php echo htmlspecialchars($theme); ?>
            </span>
        </p>

        <p>
            10 questions vous seront posées sur ce thème.<br>
            Vous avez environ <b>1 minute par question</b> (10 minutes au total).<br><br>

            Règles du quiz :<br>
            - Pas de changement d'onglet<br>
            - Pas de copier/coller<br>
            - Pas de clic droit
        </p>

        <form id="quizForm" action="startQuiz.php" method="GET">
            <input type="hidden" name="theme" value="<?php echo htmlspecialchars($theme); ?>">

            <button id="startBtn" class="vue-btn" onclick="startQuiz(event)">
                Commencer
            </button>
        </form>

    </div>

</div>

<!-- JS -->
<script src="../../assets/js/quiz.js"></script>

<body class="view-page">
</html>