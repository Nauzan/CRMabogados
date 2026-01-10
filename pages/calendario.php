<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

// Consultamos solo los leads que tienen cita programada
try {
    $stmt = $pdo->query("SELECT nombre_completo, telefono, fecha_cita, urgencia 
                         FROM leads 
                         WHERE estado = 'consulta_agendada' 
                         ORDER BY fecha_cita ASC");
    $citas = $stmt->fetchAll();
} catch (PDOException $e) {
    $citas = [];
}

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Agenda Jurídica</h2>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header" style="background-color: #f8f9fa;">
                        <h3 class="card-title">Próximas Consultas Programadas</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-striped">
                            <thead>
                                <tr>
                                    <th>FECHA Y HORA</th>
                                    <th>CLIENTE</th>
                                    <th>CONTACTO</th>
                                    <th>URGENCIA</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($citas) > 0): ?>
                                    <?php foreach ($citas as $cita): ?>
                                    <tr>
                                        <td class="text-dark font-weight-bold">
                                            <span class="me-2">📅</span>
                                            <?php echo date('d/m/Y - H:i', strtotime($cita['fecha_cita'])); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($cita['nombre_completo']); ?></td>
                                        <td class="text-muted"><?php echo htmlspecialchars($cita['telefono']); ?></td>
                                        <td>
                                            <?php 
                                            $color = ($cita['urgencia'] == 'Alta') ? 'danger' : 'warning';
                                            echo "<span class='badge bg-$color-lt'>".ucfirst($cita['urgencia'])."</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <a href="editar-lead.php" class="btn btn-sm btn-white">Gestionar</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No hay citas programadas para los próximos días.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert mt-4 shadow-sm" style="background-color: #FFF3E0; border: none; border-left: 5px solid #EF6C00;">
            <div class="d-flex">
                <div class="me-3"><span style="font-size: 1.5rem;">💡</span></div>
                <div>
                    <h4 class="alert-title" style="color: #E65100;">Recordatorio de Gestión</h4>
                    <div class="text-muted">Los clientes aparecen aquí automáticamente cuando cambias su estado a <strong>"Consulta Agendada"</strong> en el panel de Leads o Kanban.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>