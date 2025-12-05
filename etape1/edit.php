<?php
require_once '../config.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : Aucun ID d'utilisateur n'a été fourni.");
}

$id = $_GET['id'];
$error_message = "";

try {
    $pdo = getConnection();
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = cleanInput($_POST['email']);
        $role = cleanInput($_POST['role']);
        $sql = "UPDATE users SET email = ?, role = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$email, $role, $id])) {
            if (!empty($_POST['password'])) {
                $password = hashPassword($_POST['password']);
                $stmtPw = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmtPw->execute([$password, $id]);
            }
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Erreur lors de la mise à jour.";
        }
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Erreur : Utilisateur introuvable en base de données.");
    }

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h3 class="mb-0">Modifier l'utilisateur #<?= $user['id'] ?></h3>
                </div>
                <div class="card-body">
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?= $error_message ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rôle</label>
                            <select name="role" class="form-select">
                                <option value="guest" <?= $user['role'] == 'guest' ? 'selected' : '' ?>>Invité</option>
                                <option value="editor" <?= $user['role'] == 'editor' ? 'selected' : '' ?>>Éditeur</option>
                                <option value="author" <?= $user['role'] == 'author' ? 'selected' : '' ?>>Auteur</option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Administrateur</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning text-white">Mettre à jour</button>
                            <a href="index.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>


