<?php
session_start();
include("../../config/dataBase.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$nbUsers = mysqli_fetch_assoc(
    mysqli_query($dataBaseConnection, "SELECT COUNT(*) as n FROM utilisateur")
)['n'];

$nbQuestions = mysqli_fetch_assoc(
    mysqli_query($dataBaseConnection, "SELECT COUNT(*) as n FROM question")
)['n'];

$nbQuiz = mysqli_fetch_assoc(
    mysqli_query($dataBaseConnection, "SELECT COUNT(DISTINCT theme) as n FROM question")
)['n'];

$allQuiz = mysqli_query($dataBaseConnection,
    "SELECT 
        q.theme,
        COUNT(*) as nb_questions,
        MIN(q.date_creation) as date_creation,
        CONCAT(u.prenom, ' ', u.nom) as createur
     FROM question q
     JOIN utilisateur u 
        ON q.id_utilisateur = u.id_utilisateur
     GROUP BY q.theme
     ORDER BY date_creation DESC");

$myQuiz = mysqli_query($dataBaseConnection,
    "SELECT 
        theme, 
        MIN(date_creation) as date_creation
     FROM question
     WHERE id_utilisateur = " . (int)$_SESSION['id_utilisateur'] . "
     GROUP BY theme
     ORDER BY date_creation DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../../includes/header.php"; ?>

    <link rel="stylesheet" href="../../assets/css/adminDashboard.css">

    <title>QuizGalaxy • Dashboard Admin</title>
</head>

<body>

<?php include "../../includes/navbar.php"; ?>

<div class="admin-nav">
    <div class="brand">
        Quiz<span>Galaxy</span> 🛡️
    </div>

    <div class="nav-links">
        <a href="../../index.php">← Retour au site</a>
        <a href="../auth/logout.php" style="color:var(--danger);">
            Déconnexion
        </a>
    </div>
</div>

<div class="wrap">

    <h1 class="page-title">Dashboard</h1>

    <p class="page-subtitle">
        Connecté en tant que
        <strong>
            <?php echo htmlspecialchars($_SESSION['prenom'] ?? ''); ?>
        </strong>
    </p>

    <!-- TOUS LES QUIZ -->
    <p class="section-label">Tous les quiz</p>

    <div class="quiz-table-wrap">
        <table class="quiz-table">

            <thead>
                <tr>
                    <th>Thème du quiz</th>
                    <th>Créateur</th>
                    <th>Date de création</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!$allQuiz || mysqli_num_rows($allQuiz) === 0): ?>

                <tr class="empty-row">
                    <td colspan="3">
                        Aucun quiz disponible.
                    </td>
                </tr>

            <?php else: ?>

                <?php while ($q = mysqli_fetch_assoc($allQuiz)): ?>

                    <tr>

                        <td>
                            <span class="badge-theme">
                                <?php echo htmlspecialchars($q['theme']); ?>
                            </span>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($q['createur']); ?>
                        </td>

                        <td>
                            <?php
                            echo $q['date_creation']
                                ? date('d/m/Y', strtotime($q['date_creation']))
                                : '—';
                            ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php endif; ?>

            </tbody>

        </table>
    </div>

    <!-- STATISTIQUES -->
    <div class="stats-section">

        <p class="section-label">Statistiques</p>

        <div class="stats-grid">

            <div class="stat-card">
                <span class="stat-number">
                    <?php echo $nbUsers; ?>
                </span>

                <span class="stat-label">
                    Utilisateurs inscrits
                </span>
            </div>

            <div class="stat-card">
                <span class="stat-number">
                    <?php echo $nbQuiz; ?>
                </span>

                <span class="stat-label">
                    Nombre de quiz
                </span>
            </div>

            <div class="stat-card">
                <span class="stat-number">
                    <?php echo $nbQuestions; ?>
                </span>

                <span class="stat-label">
                    Nombre de questions
                </span>
            </div>

        </div>
    </div>

    <!-- ACTIONS -->
    <div class="actions-row">

        <a href="../quiz/creatQuiz.php" class="btn-action">
            <span class="icon">➕</span>
            Ajouter une question
        </a>

        <a href="../quiz/editQuiz.php" class="btn-action">
            <span class="icon">🗂️</span>
            Gérer les quiz
        </a>

        <a href="users.php" class="btn-action">
            <span class="icon">👥</span>
            Gérer les utilisateurs
        </a>

    </div>

    <!-- MES QUIZ -->
    <p class="section-label">Quiz que j'ai créés</p>

    <div class="quiz-table-wrap">

        <table class="quiz-table">

            <thead>
                <tr>
                    <th>Thème</th>
                    <th>Date de création</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!$myQuiz || mysqli_num_rows($myQuiz) === 0): ?>

                <tr class="empty-row">
                    <td colspan="2">
                        Vous n'avez créé aucun quiz.
                    </td>
                </tr>

            <?php else: ?>

                <?php while ($q = mysqli_fetch_assoc($myQuiz)): ?>

                    <tr>

                        <td>
                            <span class="badge-theme">
                                <?php echo htmlspecialchars($q['theme']); ?>
                            </span>
                        </td>

                        <td>
                            <?php
                            echo $q['date_creation']
                                ? date('d/m/Y', strtotime($q['date_creation']))
                                : '—';
                            ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>