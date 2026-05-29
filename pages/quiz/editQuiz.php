<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

/* sécurité admin */

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../../index.php");
    exit();
}

$message = "";

/* SUPPRESSION QUESTION */

if (isset($_GET['delete'])) {

    $id_question = intval($_GET['delete']);

    $sql = "DELETE FROM question WHERE id_question = ?";
    $stmt = mysqli_prepare($dataBaseConnection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_question);
    mysqli_stmt_execute($stmt);

    header("Location: editQuiz.php");
    exit();
}


/* SELECTION QUESTION A EDITER */

$questionToEdit = null;

if (isset($_GET['edit'])) {

    $id_question = intval($_GET['edit']);

    $sql = "SELECT * FROM question WHERE id_question = ?";
    $stmt = mysqli_prepare($dataBaseConnection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_question);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $questionToEdit = mysqli_fetch_assoc($result);
}


/* MODIFICATION QUESTION */

if (isset($_POST['update'])) {

    $id_question = intval($_POST['id_question']);
    $question = $_POST['question'];
    $r1 = $_POST['reponse1'];
    $r2 = $_POST['reponse2'];
    $r3 = $_POST['reponse3'];
    $r4 = $_POST['reponse4'];
    $bonne = intval($_POST['bonne_reponse']);
    $theme = $_POST['theme'];

    $sql = "UPDATE question 
            SET question=?, reponse1=?, reponse2=?, reponse3=?, reponse4=?, bonne_reponse=?, theme=?
            WHERE id_question=?";

    $stmt = mysqli_prepare($dataBaseConnection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssisi",
        $question,
        $r1,
        $r2,
        $r3,
        $r4,
        $bonne,
        $theme,
        $id_question
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Question modifiée avec succès ✔";
    } else {
        $message = "Erreur lors de la modification ❌";
    }
}

/* SUPPRESSION QUESTION */
if (isset($_GET['delete'])) {

    $id_question = $_GET['delete'];

    $sql = "DELETE FROM question WHERE id_question = ?";
    $stmt = mysqli_prepare($dataBaseConnection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_question);
    mysqli_stmt_execute($stmt);

    header("Location: editQuiz.php");
    exit();
}

/* LISTE QUESTIONS */

$sql = "SELECT * FROM question ORDER BY id_question DESC";
$result = mysqli_query($dataBaseConnection, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "../../includes/header.php" ?>
    <title>QuizGalaxy • Gestion des Quiz</title>
</head>
<body class="admin-page edit-page">
<?php include("../../includes/navbar.php"); ?>
<div class="container">

    <h2>Gestion des questions</h2>

    <?php if (!empty($message)) { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <!-- FORM EDIT -->

    <?php if ($questionToEdit != null) { ?>

        <h3>Modifier la question</h3>

        <form method="POST" class="form-edit">

            <input type="hidden" name="id_question" value="<?php echo $questionToEdit['id_question']; ?>">

            <label>Question</label>
            <input type="text" name="question" value="<?php echo htmlspecialchars($questionToEdit['question']); ?>" required>

            <label>Réponse 1</label>
            <input type="text" name="reponse1" value="<?php echo htmlspecialchars($questionToEdit['reponse1']); ?>" required>

            <label>Réponse 2</label>
            <input type="text" name="reponse2" value="<?php echo htmlspecialchars($questionToEdit['reponse2']); ?>" required>

            <label>Réponse 3</label>
            <input type="text" name="reponse3" value="<?php echo htmlspecialchars($questionToEdit['reponse3']); ?>" required>

            <label>Réponse 4</label>
            <input type="text" name="reponse4" value="<?php echo htmlspecialchars($questionToEdit['reponse4']); ?>" required>

            <label>Bonne réponse (1 à 4)</label>
            <input type="number" name="bonne_reponse" min="1" max="4"
                   value="<?php echo $questionToEdit['bonne_reponse']; ?>" required>

            <label>Thème</label>
            <select name="theme" required>

                <option value="maths" <?php if($questionToEdit['theme']=="maths") echo "selected"; ?>>Maths</option>
                <option value="culture" <?php if($questionToEdit['theme']=="culture") echo "selected"; ?>>Culture générale</option>
                <option value="science" <?php if($questionToEdit['theme']=="science") echo "selected"; ?>>Science</option>
                <option value="sport" <?php if($questionToEdit['theme']=="sport") echo "selected"; ?>>Sport</option>

            </select>

            <button type="submit" name="update">Mettre à jour</button>

        </form>

        <hr>

    <?php } ?>


    <!-- TABLE QUESTIONS -->

    <table class="table-admin">

        <tr>
            <th>Question</th>
            <th>Thème</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['question']); ?></td>
            <td><?php echo htmlspecialchars($row['theme']); ?></td>
            <td>

                <a href="?edit=<?php echo $row['id_question']; ?>">Modifier</a>

                <a href="?delete=<?php echo $row['id_question']; ?>"
                   onclick="return confirm('Supprimer cette question ?')">
                   Supprimer
                </a>

            </td>
        </tr>

        <?php } ?>

    </table>

</div>

<body class="admin-page edit-page">
</html>