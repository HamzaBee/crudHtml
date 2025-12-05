<?php
require_once '../config.php';


header('Content-Type: application/json');

try {
    $pdo = getConnection();
    $search = isset($_GET['search']) ? cleanInput($_GET['search']) : '';
    $sql = "SELECT * FROM users WHERE email LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => "%$search%"]);
    $users = $stmt->fetchAll();
    echo json_encode($users);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
