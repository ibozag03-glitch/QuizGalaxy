<?php
$host = 'localhost';
$dataBaseUsername = 'root';
$dataBasePassword = '';
$dataBaseName = 'QuizGalaxy';
$dataBaseConnection = mysqli_connect($host, $dataBaseUsername, $dataBasePassword, $dataBaseName);
if(!$dataBaseConnection){
    die('Erreur de Connection à la base de donnée : '.mysqli_connect_error($dataBaseConnection));
}
?>