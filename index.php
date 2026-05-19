<?php
include "config/dataBase.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "includes/header.php"; ?>
    <title>QuizGalaxy • Page d'accueil</title>
</head>
<body>
    <?php include "includes/navbar.php"; ?>

    <div class="container border">
        <section class="d-grid border col-9 m-auto p-3">
            <h3 class="ms-5">Bonjour "User"</h3>
            <div class="border border-dark overflow-hidden m-auto text-center col-3">
                <img src="" alt="LogoQG">
                <h5>QuizGalaxy</h5>
            </div>
            <p class="m-auto">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </section>
        <section class="d-grid border col-9 m-auto p-3">
            <div class="border border-dark overflow-hidden hoverElements m-auto p-5 text-center col-7">
                <h5 class="mt-3">Prêt à tester vos connaissances ?</h5>
                <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                <a href="" class="btn btn-primary text-decoration-none">Commencer Un Quiz</a>
                <a href="" class="btn btn-outline-white">Découvrire les catégories</a>
            </div>
        </section>
        <section class="d-grid border col-9 m-auto p-3">
            <div class="border border-dark homeInfo gap-3">
                <span class="col border">Elements</span>
                <span class="col border">Elements</span>
                <span class="col border">Elements</span>
                <span class="col border">Elements</span>
            </div>
        </section>
        <section class="d-grid border col-9 m-auto p-3">
            <span class="m-auto text-center">
                <h5 class="mt-3">Explorez nos catégories</h5>
                <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </span>
            <div class="border border-dark homeCategories gap-3">
                <span class="row-6 border Element btn">⚽ Sport</span>
                <span class="row-6 border Element btn">🎬 Cinéma</span>
                <span class="row-6 border Element btn">🎵 Musique</span>
                <span class="row-6 border Element btn">💻 Technologie</span>
                <span class="row-6 border Element btn">🌍 Culture générale</span>
                <span class="row-6 border Element btn">📜 Histoire</span>
                <span class="row-6 border Element btn">🔬 Sciences</span>
                <span class="row-6 border Element btn">🗺️ Géographie</span>
            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
</body>
</html>
