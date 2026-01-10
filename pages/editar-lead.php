<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: leads.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE leads SET nombre_completo = ?, email = ?, telefono = ?, estado = ?, valor_estimado = ? WHERE id = ?");
    $stmt->execute([$_POST['nombre'], $_POST['email'], $_POST['telefono'], $_POST['estado'], $_POST['valor'], $id]);
    header("Location: leads.php"); exit();
}

$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

include '../includes/header.php';
?>
<div class="page-wrapper">
    <div class="container-xl mt-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Editar Cliente: <?php echo htmlspecialchars($lead['nombre_completo']); ?></h3></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>"></div>
                    <div class="mb-3"><label class="form-label">Teléfono</label><input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($lead['telefono']); ?>"></div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="nuevo" <?php echo $lead['estado'] == 'nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                            <option value="contratado" <?php echo $lead['estado'] == 'contratado' ? 'selected' : ''; ?>>Contratado</option>
                            <option value="perdido" <?php echo $lead['estado'] == 'perdido' ? 'selected' : ''; ?>>Perdido</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Valor Estimado</label><input type="number" name="valor" class="form-control" value="<?php echo $lead['valor_estimado']; ?>"></div>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="leads.php" class="btn btn-link">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>