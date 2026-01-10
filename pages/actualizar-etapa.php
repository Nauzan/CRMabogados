<?php
require_once '../includes/db.php'; // Asegúrate de que la ruta a db.php sea correcta

if (isset($_POST['id']) && isset($_POST['etapa'])) {
    try {
        $id = $_POST['id'];
        $etapa = $_POST['etapa'];

        $stmt = $pdo->prepare("UPDATE leads SET estado = ? WHERE id = ?");
        $stmt->execute([$etapa, $id]);

        echo "Éxito: Lead $id movido a $etapa";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Faltan datos";
}