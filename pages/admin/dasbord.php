<?php
session_start();
include("../../config/dataBase.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$nbUsers      = mysqli_fetch_assoc(mysqli_query($dataBaseConnection, "SELECT COUNT(*) as n FROM utilisateur"))['n'];
$nbQuestions  = mysqli_fetch_assoc(mysqli_query($dataBaseConnection, "SELECT COUNT(*) as n FROM question"))['n'];
$nbTentatives = mysqli_fetch_assoc(mysqli_query($dataBaseConnection, "SELECT COUNT(*) as n FROM tentative WHERE date_fin IS NOT NULL"))['n'];
$moyScore     = mysqli_fetch_assoc(mysqli_query($dataBaseConnection, "SELECT ROUND(AVG(score),1) as m FROM tentative WHERE score > 0"))['m'] ?? 0;

$lastTentatives = mysqli_query($dataBaseConnection,
    "SELECT t.score, t.date_debut, u.prenom, u.nom
     FROM tentative t JOIN utilisateur u ON t.id_utilisateur = u.id_utilisateur
     WHERE t.date_fin IS NOT NULL
     ORDER BY t.date_debut DESC LIMIT 8");

$parTheme = mysqli_query($dataBaseConnection,
    "SELECT theme, COUNT(*) as n FROM question GROUP BY theme ORDER BY n DESC");

$lastUsers = mysqli_query($dataBaseConnection,
    "SELECT prenom, nom, email, role_utilisateur, date_inscription
     FROM utilisateur ORDER BY date_inscription DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="../../assets/css/Dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>QuizGalaxy • Admin Dashboard</title>
</head>
<body>

<div class="admin-nav">
    <span>🛡️ <strong>Administration QuizGalaxy</strong></span>
    <div>
        <a href="../../index.php">← Retour au site</a>
        &nbsp;|&nbsp;
        <a href="../auth/logout.php">Déconnexion</a>
    </div>
</div>

<div class="container">

    <div class="admin-header">
        <h2>Dashboard</h2>
        <small style="color:#6b7280;">Connecté en tant que
            <strong><?php echo htmlspecialchars($_SESSION['prenom'] ?? ''); ?></strong>
        </small>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?php echo $nbUsers; ?></span>
            <span class="stat-label">👤 Utilisateurs</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $nbQuestions; ?></span>
            <span class="stat-label">❓ Questions</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $nbTentatives; ?></span>
            <span class="stat-label">🎮 Quiz joués</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $moyScore; ?>/20</span>
            <span class="stat-label">📊 Score moyen</span>
        </div>
    </div>

    <div class="actions-rapides">
        <a href="../quiz/creatQuiz.php" class="btn-action">➕ Ajouter une question</a>
        <a href="../quiz/editQuiz.php"  class="btn-action">✏️ Gérer les questions</a>
        <a href="users.php"            class="btn-action">👥 Gérer les utilisateurs</a>
        <a href="../classement.php"    class="btn-action gris">🏆 Classement</a>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="bg-white rounded-3 p-4 shadow-sm">
                <h5 class="fw-bold mb-3">🕑 Dernières tentatives</h5>
                <?php if (mysqli_num_rows($lastTentatives) === 0): ?>
                    <p class="text-muted">Aucune tentative pour l'instant.</p>
                <?php else: ?>
                <table class="recent-table">
                    <thead><tr><th>Joueur</th><th>Score</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php while ($t = mysqli_fetch_assoc($lastTentatives)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($t['prenom'] . ' ' . $t['nom']); ?></td>
                        <td><strong><?php echo $t['score']; ?>/20</strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($t['date_debut'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-5">
            <div class="bg-white rounded-3 p-4 shadow-sm mb-4">
                <h5 class="fw-bold mb-3">📚 Questions par thème</h5>
                <?php while ($t = mysqli_fetch_assoc($parTheme)): ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge-theme"><?php echo htmlspecialchars($t['theme']); ?></span>
                    <strong><?php echo $t['n']; ?> questions</strong>
                </div>
                <?php endwhile; ?>
            </div>

            <div class="bg-white rounded-3 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">👥 Derniers inscrits</h5>
                    <a href="users.php" class="btn btn-sm btn-outline-primary" style="font-size:.8rem;">Tous voir</a>
                </div>
                <table class="recent-table">
                    <thead><tr><th>Nom</th><th>Rôle</th></tr></thead>
                    <tbody>
                    <?php while ($u = mysqli_fetch_assoc($lastUsers)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></td>
                        <td>
                            <span class="badge-theme" style="background:<?php echo $u['role_utilisateur']==='admin'?'#fee2e2;color:#dc2626':'#dcfce7;color:#16a34a'; ?>">
                                <?php echo $u['role_utilisateur']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</body>
</html>