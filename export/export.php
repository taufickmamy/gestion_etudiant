<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();

$status_filter = trim($_GET['status'] ?? '');

$where = '';
$params = [];
if ($status_filter !== '') {
    $where = 'WHERE status = ?';
    $params[] = $status_filter;
}

if (isset($_GET['format']) && $_GET['format'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="etudiants_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($output, ['N° Inscription', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Date de Naissance', 'Genre', 'Adresse', 'Filière', 'Date d\'inscription', 'Statut']);

    $stmt = $db->prepare("SELECT * FROM students $where ORDER BY last_name, first_name");
    $stmt->execute($params);
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $row['enrollment_number'],
            $row['last_name'],
            $row['first_name'],
            $row['email'],
            $row['phone'],
            $row['date_of_birth'],
            $row['gender'],
            $row['address'],
            $row['field_of_study'],
            $row['enrollment_date'],
            $row['status'],
        ]);
    }
    fclose($output);
    exit;
}

$stmt = $db->prepare("SELECT status, COUNT(*) as count FROM students GROUP BY status");
$stmt->execute();
$stats = $stmt->fetchAll();
$total = array_sum(array_column($stats, 'count'));

$stmt = $db->prepare("SELECT * FROM students $where ORDER BY last_name, first_name");
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export - Gestion des Étudiants</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Gestion des Étudiants</div>
        <div class="nav-links">
            <a href="../index.php">Accueil</a>
            <a href="../dashboard.php">Tableau de bord</a>
            <a href="../students/index.php">Étudiants</a>
            <a href="export.php" class="active">Export</a>
            <span class="user-greeting"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="container">
        <h1>Export des données</h1>

        <div class="stats-grid">
            <div class="stat-card stat-total">
                <h3>Total</h3>
                <p class="stat-number"><?= $total ?></p>
            </div>
            <?php foreach ($stats as $s): ?>
                <div class="stat-card stat-<?= $s['status'] ?>">
                    <h3><?= ucfirst($s['status']) ?></h3>
                    <p class="stat-number"><?= $s['count'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="export-actions">
            <h2>Exporter en CSV</h2>
            <form method="GET" class="search-row">
                <select name="status">
                    <option value="">Tous les statuts</option>
                    <option value="active" <?= $status_filter === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= $status_filter === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                    <option value="graduated" <?= $status_filter === 'graduated' ? 'selected' : '' ?>>Diplômé</option>
                    <option value="suspended" <?= $status_filter === 'suspended' ? 'selected' : '' ?>>Suspendu</option>
                </select>
                <button type="submit" name="format" value="csv" class="btn btn-primary">Télécharger CSV</button>
            </form>
        </div>

        <h2>Aperçu des données (<?= count($students) ?> étudiants)</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>N° Inscription</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Filière</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="6" class="text-center">Aucune donnée à exporter.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['enrollment_number']) ?></td>
                            <td><?= htmlspecialchars($student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['first_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['field_of_study'] ?? '-') ?></td>
                            <td><span class="status status-<?= $student['status'] ?>"><?= htmlspecialchars($student['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
