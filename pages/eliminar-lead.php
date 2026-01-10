<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error al eliminar: " . $e->getMessage());
    }
}

header("Location: leads.php");
exit();
?>