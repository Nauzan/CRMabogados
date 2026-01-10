<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC");
    $leads = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}

include '../includes/header.php';
?>
<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: #3E2723;">Clientes Potenciales (Leads)</h2>
                </div>
                <div class="col-auto">
                    <a href="agregar-lead.php" class="btn btn-primary">+ Nuevo Lead</a>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>NOMBRE</th>
                            <th>EMAIL / TELÉFONO</th>
                            <th>ESTADO</th>
                            <th>FECHA</th>
                            <th class="w-1">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($lead['nombre_completo']); ?></strong></td>
                            <td>
                                <div class="text-muted"><?php echo htmlspecialchars($lead['email']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($lead['telefono']); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-blue-lt"><?php echo str_replace('_', ' ', $lead['estado']); ?></span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="editar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-white btn-sm">Ver</a>
                                    <a href="eliminar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-danger btn-sm">Borrar</a>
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
<?php include '../includes/footer.php'; ?>