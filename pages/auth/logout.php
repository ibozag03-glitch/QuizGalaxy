<?php
include "../../config/dataBase.php";
session_start();

session_destroy();
header("Location: http://localhost/QuizGalaxy/");
exit();

?>