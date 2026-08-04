<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? 0);
$errors = [];

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $enrollment_number = trim($_POST['enrollment_number'] ?? '');
    $field_of_study = trim($_POST['field_of_study'] ?? '');
    $status = trim($_POST['status'] ?? 'active');

    if ($first_name === '') $errors[] = 'Le prénom est requis.';
    if ($last_name === '') $errors[] = 'Le nom est requis.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email valide requis.';
    if ($enrollment_number === '') $errors[] = 'Le numéro d\'inscription est requis.';

    if (empty($errors)) {
        try {
            $stmt = $db->prepare('UPDATE students SET first_name=?, last_name=?, email=?, phone=?, date_of_birth=?, gender=?, address=?, enrollment_number=?, field_of_study=?, status=? WHERE id=?');
            $stmt->execute([$first_name, $last_name, $email, $phone ?: null, $date_of_birth ?: null, $gender ?: null, $address ?: null, $enrollment_number, $field_of_study ?: null, $status, $id]);
            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = 'Cet email ou numéro d\'inscription existe déjà.';
            } else {
                $errors[] = 'Erreur : ' . $e->getMessage();
            }
        }
    }
}

$stmt = $db->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant - Gestion des Étudiants</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Gestion des Étudiants</div>
        <div class="nav-links">
            <a href="../index.php">Accueil</a>
            <a href="../dashboard.php">Tableau de bord</a>
            <a href="index.php">Étudiants</a>
            <span class="user-greeting"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="container">
        <h1>Modifier un étudiant</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Prénom *</label>
                    <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($_POST['first_name'] ?? $student['first_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Nom *</label>
                    <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($_POST['last_name'] ?? $student['last_name']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $student['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? $student['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date de naissance</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? $student['date_of_birth'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="gender">Genre</label>
                    <select id="gender" name="gender">
                        <option value="">Sélectionner</option>
                        <option value="M" <?= ($_POST['gender'] ?? $student['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Masculin</option>
                        <option value="F" <?= ($_POST['gender'] ?? $student['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Féminin</option>
                        <option value="Other" <?= ($_POST['gender'] ?? $student['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="enrollment_number">N° Inscription *</label>
                    <input type="text" id="enrollment_number" name="enrollment_number" value="<?= htmlspecialchars($_POST['enrollment_number'] ?? $student['enrollment_number']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="field_of_study">Filière</label>
                    <input type="text" id="field_of_study" name="field_of_study" value="<?= htmlspecialchars($_POST['field_of_study'] ?? $student['field_of_study'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="address">Adresse</label>
                <textarea id="address" name="address" rows="3"><?= htmlspecialchars($_POST['address'] ?? $student['address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">Statut</label>
                <select id="status" name="status">
                    <option value="active" <?= ($_POST['status'] ?? $student['status']) === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= ($_POST['status'] ?? $student['status']) === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                    <option value="graduated" <?= ($_POST['status'] ?? $student['status']) === 'graduated' ? 'selected' : '' ?>>Diplômé</option>
                    <option value="suspended" <?= ($_POST['status'] ?? $student['status']) === 'suspended' ? 'selected' : '' ?>>Suspendu</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
