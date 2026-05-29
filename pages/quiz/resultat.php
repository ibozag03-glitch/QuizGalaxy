<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

// vérification connexion
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_utilisateur'];
$id_tentative = $_POST['id_tentative'];

$score = 0;
$total = 10;
$details = [];

/* TRAITEMENT DES REPONSES */

foreach ($_POST as $key => $value) {

    if ($key == "id_tentative") continue;

    // récupération id question
    $id_question = str_replace("q", "", $key);

    // récupération question (sécurisé)
    $sql = "SELECT * FROM question WHERE id_question = ?";
    $stmt = mysqli_prepare($dataBaseConnection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_question);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $question = mysqli_fetch_assoc($result);

    if (!$question) continue;

    $bonne = $question['bonne_reponse'];

    $estCorrect = ($value == $bonne) ? 1: 0;
   

    if ($estCorrect) {
        $score++;
    }

    // stockage des détails pour affichage
    $details[] = [
        "question" => $question['question'],
        "user" => $value,
        "correct" => $bonne,
        "text" => (!empty($value) && isset($question["reponse".$value]))
    ? $question["reponse".$value]
    : "",
        "correct_text" => $question["reponse".$bonne],
        "isCorrect" => $estCorrect
    ];

    /* insertion réponse (sécurisé) */
    $sqlRep = "INSERT INTO reponse (id_tentative, id_question, reponse_utilisateur, correcte)
               VALUES (?, ?, ?, ?)";

    $stmtRep = mysqli_prepare($dataBaseConnection, $sqlRep);
    mysqli_stmt_bind_param($stmtRep, "iiii", $id_tentative, $id_question, $value, $estCorrect);

    mysqli_stmt_execute($stmtRep);
}

/* CALCUL NOTE SUR 20 */

$note = ($score / $total) * 20;

/* mise à jour tentative */
$date_fin = date("Y-m-d H:i:s");

$sqlUpdate = "UPDATE tentative 
              SET score = ?, date_fin = ?
              WHERE id_tentative = ?";

$stmtUpdate = mysqli_prepare($dataBaseConnection, $sqlUpdate);
mysqli_stmt_bind_param($stmtUpdate, "dsi", $note, $date_fin, $id_tentative);
mysqli_stmt_execute($stmtUpdate);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include ("../../includes/header.php"); ?> 
    <title>Résultat</title>
</head>
<body class="result-page">
<?php include("../../includes/navbar.php"); ?>
    <div class="result">

        <h2>Ton score : <?php echo $note; ?>/20</h2>
        <a href="../../index.php" class="text-decoration-none">Retourner à la pages d'accueil</a>

        <h3>Détails :</h3>

        <?php foreach ($details as $d) { ?>

            <div class="box <?php echo $d['isCorrect'] ? 'ok' : 'bad'; ?>">

                <p><b><?php echo $d['question']; ?></b></p>

                <p>Ta réponse : <?php echo $d['text']; ?></p>

                <?php if (!$d['isCorrect']) { ?>
                    <p>Bonne réponse : <?php echo $d['correct_text']; ?></p>
                <?php } ?>

            </div>

        <?php } ?>

    </div>

</body>
</html>