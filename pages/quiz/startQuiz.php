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

/* RECUP THEME */

$theme = $_GET['theme'] ?? '';

if ($theme == '') {
    header("Location: ../../index.php");
    exit();
}

/* QUESTIONS ALEATOIRES */

$sql = "SELECT * FROM question WHERE theme = ? ORDER BY RAND() LIMIT 10";

$stmt = mysqli_prepare($dataBaseConnection, $sql);
mysqli_stmt_bind_param($stmt, "s", $theme);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$questions = [];

while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}

/*  TENTATIVE */

$date_debut = date("Y-m-d H:i:s");

$sqlTentative = "INSERT INTO tentative (id_utilisateur, date_debut) VALUES (?, ?)";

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
<body>

    <div id="timer"></div>

    <h2>QCM - Thème : <?php echo htmlspecialchars($theme); ?></h2>

    <form action="resultat.php" method="POST">

        <input type="hidden" name="id_tentative" value="<?php echo $id_tentative; ?>">

        <?php $index = 1;
        foreach ($questions as $q) {?>

        <div class="question">

            <p><?php echo $index . ". " . $q['question']; ?></p>

            <label>
                <input type="radio" name="q<?php echo $q['id']; ?>" value="1">
                <?php echo $q['reponse1']; ?>
            </label><br>

            <label>
                <input type="radio" name="q<?php echo $q['id']; ?>" value="2">
                <?php echo $q['reponse2']; ?>
            </label><br>

            <label>
                <input type="radio" name="q<?php echo $q['id']; ?>" value="3">
                <?php echo $q['reponse3']; ?>
            </label><br>

            <label>
                <input type="radio" name="q<?php echo $q['id']; ?>" value="4">
                <?php echo $q['reponse4']; ?>
            </label><br>

        </div>

        <?php $index++;}?>

        <button type="submit">Valider le quiz</button>

    </form>

    <script src="../../assets/js/antiCheat.js"></script>

</body>
</html>