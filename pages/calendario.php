<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../includes/db.php';

// Consultamos solo los leads que tienen fecha de cita
$stmt = $pdo->query("SELECT id, nombre_completo, tipo_caso, fecha_cita, estado 
                     FROM leads 
                     WHERE fecha_cita IS NOT NULL 
                     ORDER BY fecha_cita ASC");
$citas = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">📅 Agenda de Citas</h2>
                <div class="text-muted mt-1">Lista cronológica de consultas agendadas</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Cliente</th>
                            <th>Tipo de Caso</th>
                            <th>Estado</th>
                            <th class="w-1">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($citas)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">No tienes citas programadas actualmente.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($citas as $cita): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-primary">
                                            <?php echo date('d/m/Y', strtotime($cita['fecha_cita'])); ?>
                                        </div>
                                        <div class="small text-muted">
                                            <?php echo date('H:i A', strtotime($cita['fecha_cita'])); ?>
                                        </div>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($cita['nombre_completo']); ?></strong></td>
                                    <td class="text-capitalize text-muted"><?php echo $cita['tipo_caso']; ?></td>
                                    <td>
                                        <span class="badge bg-orange-lt"><?php echo $cita['estado']; ?></span>
                                    </td>
                                    <td>
                                        <a href="ver-lead.php?id=<?php echo $cita['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            Ver Perfil
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>