<?php
require_once '../config.php';
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID utilisateur manquant.");
}

$id = $_GET['id'];

try {
    $pdo = getConnection();
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if (!$user) {
        die("Utilisateur introuvable.");
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h3 class="mb-0"><i class="bi bi-person-badge"></i> Détails Utilisateur</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>ID :</strong> <?= $user['id'] ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Email :</strong> <?= htmlspecialchars($user['email']) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Rôle :</strong> 
                                <span class="badge bg-secondary"><?= htmlspecialchars($user['role']) ?></span>
                            </li>
                            <li class="list-group-item">
                                <strong>Date de création :</strong> <?= $user['created_at'] ?>
                            </li>
                        </ul>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <div>
                                <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Modifier
                                </a>
                                <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Confirmer la suppression ?');">
                                    <i class="bi bi-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
