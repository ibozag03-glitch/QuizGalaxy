<?php
session_start();
include("../../config/dataBase.php");
global $dataBaseConnection;

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$message = '';
$messageType = '';

if (isset($_GET['toggle_role'])) {
    $id      = (int)$_GET['toggle_role'];
    $newRole = $_GET['role'] === 'admin' ? 'user' : 'admin';
    if ($id !== (int)$_SESSION['id_utilisateur']) {
        $stmt = mysqli_prepare($dataBaseConnection, "UPDATE utilisateur SET role_utilisateur = ? WHERE id_utilisateur = ?");
        mysqli_stmt_bind_param($stmt, 'si', $newRole, $id);
        mysqli_stmt_execute($stmt);
        $message = "Rôle mis à jour.";
        $messageType = 'success';
    } else {
        $message = "Vous ne pouvez pas modifier votre propre rôle.";
        $messageType = 'error';
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== (int)$_SESSION['id_utilisateur']) {
        $stmt = mysqli_prepare($dataBaseConnection, "DELETE FROM utilisateur WHERE id_utilisateur = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Utilisateur supprimé.";
            $messageType = 'success';
        } else {
            $message = "Erreur lors de la suppression.";
            $messageType = 'error';
        }
    } else {
        $message = "Vous ne pouvez pas vous supprimer vous-même.";
        $messageType = 'error';
    }
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = mysqli_prepare($dataBaseConnection,
        "SELECT u.*, COUNT(t.id_tentative) as nb_quiz, ROUND(MAX(t.score),1) as meilleur
         FROM utilisateur u
         LEFT JOIN tentative t ON t.id_utilisateur = u.id_utilisateur AND t.date_fin IS NOT NULL
         WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?
         GROUP BY u.id_utilisateur ORDER BY u.date_inscription DESC");
    mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $users = mysqli_stmt_get_result($stmt);
} else {
    $users = mysqli_query($dataBaseConnection,
        "SELECT u.*, COUNT(t.id_tentative) as nb_quiz, ROUND(MAX(t.score),1) as meilleur
         FROM utilisateur u
         LEFT JOIN tentative t ON t.id_utilisateur = u.id_utilisateur AND t.date_fin IS NOT NULL
         GROUP BY u.id_utilisateur ORDER BY u.date_inscription DESC");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/admin.css">
     <?php  include "../../includes/header.php" ?>
    <title>QuizGalaxy • Gestion utilisateurs</title>
</head>
<body>

<?php include "../../includes/navbar.php" ?>
<div class="admin-nav">
    <span>🛡️ <strong>Administration QuizGalaxy</strong></span>
    <div>
        <a href="dasbord.php">← Dashboard</a>
        &nbsp;|&nbsp;
        <a href="../auth/logout.php">Déconnexion</a>
    </div>
</div>

<div class="container">
    <h2>👥 Gestion des utilisateurs</h2>

    <?php if ($message !== ''): ?>
        <p class="message <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="GET" style="display:flex;gap:10px;margin-bottom:20px;">
        <input type="text" name="search" placeholder="Rechercher par nom, prénom ou email..."
               value="<?php echo htmlspecialchars($search); ?>"
               style="flex:1;padding:10px 14px;border:1px solid #ddd;border-radius:8px;">
        <button type="submit" style="width:auto;padding:10px 20px;">🔍 Rechercher</button>
        <?php if ($search): ?>
        <a href="users.php" style="padding:10px 16px;background:#6b7280;color:white;border-radius:8px;text-decoration:none;font-weight:600;">✕ Effacer</a>
        <?php endif; ?>
    </form>

    <table class="table-admin">
        <thead>
            <tr>
                <th>#</th>
                <th style="text-align:left;">Utilisateur</th>
                <th style="text-align:left;">Email</th>
                <th>Rôle</th>
                <th>Quiz joués</th>
                <th>Meilleur</th>
                <th>Inscrit le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($users) === 0): ?>
        <tr><td colspan="8" style="text-align:center;padding:30px;color:#999;">Aucun utilisateur trouvé.</td></tr>
        <?php else: ?>
        <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td style="color:#999;"><?php echo $u['id_utilisateur']; ?></td>
            <td style="text-align:left;font-weight:600;">
                <?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?>
                <?php if ($u['id_utilisateur'] == $_SESSION['id_utilisateur']): ?>
                    <span style="font-size:.75rem;color:#2563eb;">(vous)</span>
                <?php endif; ?>
            </td>
            <td style="text-align:left;font-size:.85rem;color:#6b7280;"><?php echo htmlspecialchars($u['email']); ?></td>
            <td>
                <span style="background:<?php echo $u['role_utilisateur']==='admin'?'#fee2e2;color:#dc2626':'#dcfce7;color:#16a34a'; ?>;padding:3px 10px;border-radius:20px;font-size:.8rem;font-weight:600;">
                    <?php echo $u['role_utilisateur']; ?>
                </span>
            </td>
            <td><?php echo $u['nb_quiz'] ?? 0; ?></td>
            <td><?php echo $u['meilleur'] ? $u['meilleur'] . '/20' : '—'; ?></td>
            <td style="font-size:.85rem;"><?php echo date('d/m/Y', strtotime($u['date_inscription'])); ?></td>
            <td>
                <?php if ($u['id_utilisateur'] != $_SESSION['id_utilisateur']): ?>
                <a href="users.php?toggle_role=<?php echo $u['id_utilisateur']; ?>&role=<?php echo $u['role_utilisateur']; ?>"
                   onclick="return confirm('Changer le rôle ?')"
                   style="background:#f59e0b;color:white;padding:4px 9px;border-radius:6px;font-size:.8rem;margin-right:4px;">
                    <?php echo $u['role_utilisateur'] === 'admin' ? '⬇ user' : '⬆ admin'; ?>
                </a>
                <a href="users.php?delete=<?php echo $u['id_utilisateur']; ?>"
                   onclick="return confirm('Supprimer cet utilisateur ?')"
                   style="background:#ef4444;color:white;padding:4px 9px;border-radius:6px;font-size:.8rem;">
                    🗑
                </a>
                <?php else: ?>
                <span style="color:#9ca3af;font-size:.8rem;">—</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>