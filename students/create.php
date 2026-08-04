<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();
$errors = [];
$old = $_POST;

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
            $stmt = $db->prepare('INSERT INTO students (first_name, last_name, email, phone, date_of_birth, gender, address, enrollment_number, field_of_study, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$first_name, $last_name, $email, $phone ?: null, $date_of_birth ?: null, $gender ?: null, $address ?: null, $enrollment_number, $field_of_study ?: null, $status]);
            header('Location: index.php?created=1');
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un étudiant - Gestion des Étudiants</title>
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
        <h1>Ajouter un étudiant</h1>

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
                    <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Nom *</label>
                    <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date de naissance</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?= htmlspecialchars($old['date_of_birth'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="gender">Genre</label>
                    <select id="gender" name="gender">
                        <option value="">Sélectionner</option>
                        <option value="M" <?= ($old['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Masculin</option>
                        <option value="F" <?= ($old['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Féminin</option>
                        <option value="Other" <?= ($old['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="enrollment_number">N° Inscription *</label>
                    <input type="text" id="enrollment_number" name="enrollment_number" value="<?= htmlspecialchars($old['enrollment_number'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="field_of_study">Filière</label>
                    <input type="text" id="field_of_study" name="field_of_study" value="<?= htmlspecialchars($old['field_of_study'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="address">Adresse</label>
                <textarea id="address" name="address" rows="3"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">Statut</label>
                <select id="status" name="status">
                    <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                    <option value="graduated" <?= ($old['status'] ?? '') === 'graduated' ? 'selected' : '' ?>>Diplômé</option>
                    <option value="suspended" <?= ($old['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspendu</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
