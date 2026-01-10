<?php
require_once '../includes/db.php';

if (isset($_POST['id']) && isset($_POST['estado'])) {
    $id = $_POST['id'];
    $estado = $_POST['estado'];
    
    $stmt = $pdo->prepare("UPDATE leads SET estado = ? WHERE id = ?");
    $stmt->execute([$estado, $id]);
    echo "OK";
}
?>