<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$db = (new Database())->getConnection();

$totalStudents = $db->query('SELECT COUNT(*) FROM students')->fetchColumn();
$activeStudents = $db->query("SELECT COUNT(*) FROM students WHERE status = 'active'")->fetchColumn();
$graduatedStudents = $db->query("SELECT COUNT(*) FROM students WHERE status = 'graduated'")->fetchColumn();
$recentStudents = $db->query('SELECT * FROM students ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion des Étudiants</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Gestion des Étudiants</div>
        <div class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="dashboard.php" class="active">Tableau de bord</a>
            <a href="students/index.php">Étudiants</a>
            <a href="export/export.php">Export</a>
            <span class="user-greeting"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="auth/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="container">
        <h1>Tableau de bord</h1>

        <div class="stats-grid">
            <div class="stat-card stat-total">
                <h3>Total Étudiants</h3>
                <p class="stat-number"><?= $totalStudents ?></p>
            </div>
            <div class="stat-card stat-active">
                <h3>Actifs</h3>
                <p class="stat-number"><?= $activeStudents ?></p>
            </div>
            <div class="stat-card stat-graduated">
                <h3>Diplômés</h3>
                <p class="stat-number"><?= $graduatedStudents ?></p>
            </div>
        </div>

        <div class="recent-section">
            <h2>Derniers étudiants inscrits</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>N° Inscription</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentStudents)): ?>
                        <tr><td colspan="5" class="text-center">Aucun étudiant inscrit.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentStudents as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['enrollment_number']) ?></td>
                                <td><?= htmlspecialchars($student['last_name']) ?></td>
                                <td><?= htmlspecialchars($student['first_name']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><span class="status status-<?= $student['status'] ?>"><?= htmlspecialchars($student['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
