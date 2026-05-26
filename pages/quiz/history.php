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

/* RECUPERATION HISTORIQUE */

$sql = "SELECT * FROM tentative 
        WHERE id_utilisateur = ?
        ORDER BY date_debut DESC";

$stmt = mysqli_prepare($dataBaseConnection, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/* calcul moyenne */
$total = 0;
$nb = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="history-page">
<?php include("../../includes/navbar.php"); ?>
    <div class="history">

        <h2>Mon historique de quiz</h2>

        <table class="history-table">

            <tr>
                <th>Date</th>
                <th>Score</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { 
                    $total += $row['score'];
                    $nb++;
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['date_fin']); ?></td>
                    <td><?php echo htmlspecialchars($row['score']); ?>/20</td>
                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="2">Aucun quiz effectué</td>
                </tr>

            <?php } ?>

        </table>

        <br>

        <h3>
            Moyenne :
            <?php 
                echo ($nb > 0) ? round($total / $nb, 2) : "0";
            ?> /20
        </h3>

    </div>

<body class="history-page">
</html>