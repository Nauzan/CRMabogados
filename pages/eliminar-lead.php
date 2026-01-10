<<<<<<< HEAD
<?php
session_start();

// 1. SEGURIDAD: Solo usuarios logueados pueden borrar
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

// 2. VERIFICAR QUE LLEGUE UN ID VÁLIDO
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_lead = $_GET['id'];

    try {
        // 3. EJECUTAR EL BORRADO
        $sql = "DELETE FROM leads WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([$id_lead]);

        if ($resultado) {
            // Redirigir con mensaje de éxito (usando una variable en la URL)
            header("Location: leads.php?mensaje=eliminado");
            exit();
        }
    } catch (PDOException $e) {
        die("Error al eliminar el registro: " . $e->getMessage());
    }
} else {
    // Si no hay ID, volvemos a la lista
    header("Location: leads.php");
    exit();
=======
<?php
session_start();

// 1. SEGURIDAD: Solo usuarios logueados pueden borrar
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

// 2. VERIFICAR QUE LLEGUE UN ID VÁLIDO
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_lead = $_GET['id'];

    try {
        // 3. EJECUTAR EL BORRADO
        $sql = "DELETE FROM leads WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([$id_lead]);

        if ($resultado) {
            // Redirigir con mensaje de éxito (usando una variable en la URL)
            header("Location: leads.php?mensaje=eliminado");
            exit();
        }
    } catch (PDOException $e) {
        die("Error al eliminar el registro: " . $e->getMessage());
    }
} else {
    // Si no hay ID, volvemos a la lista
    header("Location: leads.php");
    exit();
>>>>>>> 86b9197 (se crea el repositorio)
}