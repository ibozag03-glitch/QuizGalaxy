<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

/* sécurité login */
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* récupération des thèmes sans doublons */
$sql = "SELECT DISTINCT theme FROM question";

$result = mysqli_query($dataBaseConnection, $sql);

$themes = [];

while($row = mysqli_fetch_assoc($result)){
    $themes[] = $row['theme'];
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Choisir une catégorie</title>

<link rel="stylesheet" href="../../assets/css/style.css">

</head>

<body class="categorie-page">
<?php include("../../includes/navbar.php"); ?>
<div class="categorie-container">

<div class="categorie-box">

<h1>Choisissez votre thème</h1>

<p>
Sélectionnez un thème avant de lancer votre QCM
</p>

<form action="viewQuiz.php" method="GET">

<select name="theme" required>

<option value="">
Choisir une catégorie
</option>

<?php
foreach($themes as $theme){
?>

<option value="<?php echo htmlspecialchars($theme); ?>">

<?php echo htmlspecialchars($theme); ?>

</option>

<?php
}
?>

</select>

<br><br>

<button type="submit">

Continuer

</button>

</form>

</div>

</div>

<body class="categorie-page">

</html>