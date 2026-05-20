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

/* MODIFICATION QUESTION */
if (isset($_POST['update'])) {

    $id_question = $_POST['id_question'];
    $question = $_POST['question'];
    $r1 = $_POST['reponse1'];
    $r2 = $_POST['reponse2'];
    $r3 = $_POST['reponse3'];
    $r4 = $_POST['reponse4'];
    $bonne = $_POST['bonne_reponse'];
    $theme = $_POST['theme'];

    $sql = "UPDATE question 
            SET question=?, reponse1=?, reponse2=?, reponse3=?, reponse4=?, bonne_reponse=?, theme=?
            WHERE id_question=?";

    $stmt = mysqli_prepare($dataBaseConnection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssii",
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
        $message = "Question modifiée ✔";
    } else {
        $message = "Erreur modification ❌";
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
$sql = "SELECT * FROM question";
$result = mysqli_query($dataBaseConnection, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Quiz</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

<div class="container">

    <h2>Gestion des questions</h2>

    <?php if (!empty($message)) { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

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
                <a href="?delete=<?php echo $row['id_question']; ?>"
                   onclick="return confirm('Supprimer cette question ?')">
                   Supprimer
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>