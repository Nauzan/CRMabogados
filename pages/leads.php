<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC");
$leads = $stmt->fetchAll();

include '../includes/header.php';
?>
<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <div class="row align-items-center">
                <div class="col"><h2 class="page-title" style="color: #3E2723;">Gestión de Clientes</h2></div>
                <div class="col-auto"><a href="agregar-lead.php" class="btn btn-primary">+ Nuevo Lead</a></div>
            </div>
        </div>
        <div class="card mt-3 shadow-sm">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>NOMBRE</th>
                            <th>ESTADO</th>
                            <th>FECHA</th>
                            <th class="w-1">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($lead['nombre_completo']); ?></strong></td>
                            <td><span class="badge bg-blue-lt"><?php echo str_replace('_', ' ', $lead['estado']); ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></td>
                            <td>
                                <div class="btn-list">
                                    <a href="editar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-outline-primary">Ver/Editar</a>
                                    <button onclick="confirmarBorrado(<?php echo $lead['id']; ?>)" class="btn btn-sm btn-outline-danger">Borrar</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
function confirmarBorrado(id) {
    if(confirm('¿Estás seguro de eliminar este registro?')) {
        window.location.href = 'eliminar-lead.php?id=' + id;
    }
}
</script>
<?php include '../includes/footer.php'; ?>