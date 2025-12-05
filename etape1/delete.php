<?php
require_once '../config.php';

// 2. On récupère id a supprimer
$id = $_GET['id'];

try {

    $pdo = getConnection();
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id]);

} catch (PDOException $e) {
    die("Erreur lors de la suppression : " . $e->getMessage());
}

// 6.  la liste principale
header('Location: index.php');
exit();
?>
