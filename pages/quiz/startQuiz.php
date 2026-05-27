<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

// sécurité login
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_utilisateur'];

/* récupération thème */
$theme = $_GET['theme'] ?? '';

if ($theme == '') {
    header("Location: categorie.php");
    exit();
}

/* questions aléatoires */
$sql = "SELECT * FROM question WHERE theme = ? ORDER BY RAND() LIMIT 10";

$stmt = mysqli_prepare($dataBaseConnection, $sql);
mysqli_stmt_bind_param($stmt, "s", $theme);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$questions = [];

while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}

/* création tentative */
$_SESSION['warnings'] = 0;
$date_debut = date("Y-m-d H:i:s");

$sqlTentative = "INSERT INTO tentative (id_utilisateur, date_debut)
                 VALUES (?, ?)";

$stmtTentative = mysqli_prepare($dataBaseConnection, $sqlTentative);
mysqli_stmt_bind_param($stmtTentative, "is", $id_user, $date_debut);
mysqli_stmt_execute($stmtTentative);

$id_tentative = mysqli_insert_id($dataBaseConnection);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>

    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="start-page">

<?php include("../../includes/navbar.php"); ?>

<div class="quiz-container">

    <div id="timer"></div>

    <h2>QCM - Thème : <?php echo htmlspecialchars($theme); ?></h2>

    <form action="resultat.php" method="POST">

        <input type="hidden" name="id_tentative" value="<?php echo $id_tentative; ?>">

        <?php
        $index = 1;

        foreach ($questions as $q) {
        ?>

        <div class="question">

            <p>
                <?php echo $index . ". " . htmlspecialchars($q['question']); ?>
            </p>

            <div class="reponses">

                <label>
                    <input type="radio" name="q<?php echo $q['id_question']; ?>" value="1">
                    <?php echo htmlspecialchars($q['reponse1']); ?>
                </label>

                <label>
                    <input type="radio" name="q<?php echo $q['id_question']; ?>" value="2">
                    <?php echo htmlspecialchars($q['reponse2']); ?>
                </label>

                <label>
                    <input type="radio" name="q<?php echo $q['id_question']; ?>" value="3">
                    <?php echo htmlspecialchars($q['reponse3']); ?>
                </label>

                <label>
                    <input type="radio" name="q<?php echo $q['id_question']; ?>" value="4">
                    <?php echo htmlspecialchars($q['reponse4']); ?>
                </label>

            </div>

        </div>

        <?php
        $index++;
        }
        ?>

        <button type="submit">Valider le quiz</button>

    </form>

</div>

<script src="../../assets/js/antiCheat.js"></script>

</body>
</html>