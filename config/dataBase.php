<?php


$dataBaseConnection = mysqli_connect("localhost", "root", "", "quizgalaxy");
if(!$dataBaseConnection){
    die('Erreur de Connection à la base de donnée : '.mysqli_connect_error());
}
