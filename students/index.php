<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR enrollment_number LIKE ?)';
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}

if ($status !== '') {
    $where[] = 'status = ?';
    $params[] = $status;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $db->prepare("SELECT COUNT(*) FROM students $whereClause");
$countStmt->execute($params);
$totalStudents = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalStudents / $limit));

$stmt = $db->prepare("SELECT * FROM students $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étudiants - Gestion des Étudiants</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Gestion des Étudiants</div>
        <div class="nav-links">
            <a href="../index.php">Accueil</a>
            <a href="../dashboard.php">Tableau de bord</a>
            <a href="index.php" class="active">Étudiants</a>
            <a href="../export/export.php">Export</a>
            <span class="user-greeting"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-actions">
            <h1>Liste des Étudiants</h1>
            <a href="create.php" class="btn btn-primary">+ Ajouter un étudiant</a>
        </div>

        <form method="GET" class="search-form">
            <div class="search-row">
                <input type="text" name="search" placeholder="Rechercher par nom, email, n° inscription..."
                       value="<?= htmlspecialchars($search) ?>">
                <select name="status">
                    <option value="">Tous les statuts</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                    <option value="graduated" <?= $status === 'graduated' ? 'selected' : '' ?>>Diplômé</option>
                    <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>Suspendu</option>
                </select>
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="index.php" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">Étudiant supprimé avec succès.</div>
        <?php elseif (isset($_GET['created'])): ?>
            <div class="alert alert-success">Étudiant ajouté avec succès.</div>
        <?php elseif (isset($_GET['updated'])): ?>
            <div class="alert alert-success">Étudiant modifié avec succès.</div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>N° Inscription</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Filière</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="8" class="text-center">Aucun étudiant trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['enrollment_number']) ?></td>
                            <td><?= htmlspecialchars($student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['first_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($student['field_of_study'] ?? '-') ?></td>
                            <td><span class="status status-<?= $student['status'] ?>"><?= htmlspecialchars($student['status']) ?></span></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                <a href="delete.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>" class="btn btn-sm">&laquo; Précédent</a>
                <?php endif; ?>
                <span class="page-info">Page <?= $page ?> sur <?= $totalPages ?></span>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>" class="btn btn-sm">Suivant &raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
