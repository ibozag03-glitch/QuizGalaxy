<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

 // sécurité admin
 if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
     header("Location: ../../index.php");
     exit();
    }

$message = "";

// ajout question
if (isset($_POST['submit'])) {

    // récupération des données
    $question = $_POST['question'];
    $r1 = $_POST['reponse1'];
    $r2 = $_POST['reponse2'];
    $r3 = $_POST['reponse3'];
    $r4 = $_POST['reponse4'];
    $bonne = $_POST['bonne_reponse'];
    $theme = $_POST['theme'];

    // requête sécurisée (anti injection SQL)
    $sql = "INSERT INTO question (question, reponse1, reponse2, reponse3, reponse4, bonne_reponse, theme)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($dataBaseConnection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssis",
        $question,
        $r1,
        $r2,
        $r3,
        $r4,
        $bonne,
        $theme
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Question ajoutée avec succès ✔";
    } else {
        $message = "Erreur lors de l'ajout ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une question</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="admin-page create-page">
<?php include("../../includes/navbar.php"); ?>
    <div class="container">

        <h2>Créer une question QCM</h2>

        <!-- message uniquement si existe -->
        <?php if ($message != "") { ?>
            <p class="message"><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Question</label>
            <input type="text" name="question" required>

            <label>Réponse 1</label>
            <input type="text" name="reponse1" required>

            <label>Réponse 2</label>
            <input type="text" name="reponse2" required>

            <label>Réponse 3</label>
            <input type="text" name="reponse3" required>

            <label>Réponse 4</label>
            <input type="text" name="reponse4" required>

            <label>Bonne réponse (1 à 4)</label>
            <input type="number" name="bonne_reponse" min="1" max="4" required>

            <label>Thème</label>
            <select name="theme" required>
                <option value="maths">Maths</option>
                <option value="culture">Culture générale</option>
                <option value="science">Science</option>
                <option value="sport">Sport</option>
                <option value="cinema">Cinéma</option>
                <option value="histoire">Histoire</option>
                <option value="technologie">Technologie</option>
                <option value="musique">Musique</option>
                <option value="geographie">Geographie</option>
            </select>

            <button type="submit" name="submit">Ajouter la question</button>

        </form>

    </div>

<body class="admin-page create-page">
</html>