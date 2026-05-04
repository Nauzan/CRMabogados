<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

// 1. CONSULTA OPTIMIZADA
try {
    // Traemos los datos y calculamos si la cita es HOY directamente en SQL para mayor rendimiento
    $stmt = $pdo->query("SELECT id, nombre_completo, telefono, fecha_cita, urgencia, tipo_caso, estado,
                         DATE(fecha_cita) = CURDATE() as es_hoy
                         FROM leads 
                         WHERE (estado = 'consulta_agendada' OR (fecha_cita IS NOT NULL AND fecha_cita != '0000-00-00 00:00:00'))
                         AND estado != 'perdido'
                         ORDER BY fecha_cita ASC");
    $citas = $stmt->fetchAll();
} catch (PDOException $e) {
    $citas = [];
}

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3 d-flex justify-content-between align-items-center">
            <h2 class="page-title" style="color: #3E2723; font-weight: bold;">
                <span class="me-2">📅</span> Agenda Jurídica
            </h2>
            <span class="badge bg-blue-lt"><?php echo count($citas); ?> Citas pendientes</span>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-hover">
                            <thead>
                                <tr>
                                    <th>FECHA Y HORA</th>
                                    <th>CLIENTE</th>
                                    <th>CONTACTO</th>
                                    <th>URGENCIA</th>
                                    <th class="w-1">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($citas) > 0): ?>
                                    <?php foreach ($citas as $cita): 
                                        // Clase para resaltar si es hoy
                                        $row_class = $cita['es_hoy'] ? 'style="background-color: #fff9db;"' : '';
                                    ?>
                                    <tr <?php echo $row_class; ?>>
                                        <td class="text-dark font-weight-bold">
                                            <?php if($cita['es_hoy']): ?>
                                                <span class="badge bg-orange mt-1 pulse-animation" style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            if ($cita['fecha_cita'] && $cita['fecha_cita'] != '0000-00-00 00:00:00') {
                                                echo date('d/m/Y', strtotime($cita['fecha_cita']));
                                                echo '<div class="text-muted small">' . date('H:i \h\s', strtotime($cita['fecha_cita'])) . '</div>';
                                            } else {
                                                echo '<span class="text-muted">Por definir</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold"><?php echo htmlspecialchars($cita['nombre_completo']); ?></div>
                                            <div class="text-muted small text-uppercase"><?php echo htmlspecialchars($cita['tipo_caso'] ?? 'General'); ?></div>
                                        </td>
                                        <td>
                                            <div class="text-muted mb-1"><?php echo htmlspecialchars($cita['telefono']); ?></div>
                                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $cita['telefono']); ?>" target="_blank" class="btn btn-sm btn-pill btn-outline-success py-0" style="font-size: 0.7rem;">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-whatsapp" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" /><path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" /></svg>
                                                WhatsApp
                                            </a>
                                        </td>
                                        <td>
                                            <?php 
                                            $color = 'info';
                                            if ($cita['urgencia'] == 'Alta') $color = 'danger';
                                            elseif ($cita['urgencia'] == 'Media') $color = 'warning';
                                            echo "<span class='badge bg-$color-lt'>".ucfirst($cita['urgencia'] ?? 'Baja')."</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="ver-lead.php?id=<?php echo $cita['id']; ?>" class="btn btn-sm btn-white">
                                                    Expediente
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="mb-2" style="font-size: 2rem;">📭</div>
                                            No hay consultas programadas.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4 border-0 bg-transparent">
            <div class="card-body p-0">
                <div class="d-flex align-items-center text-muted small">
                    <span class="me-2 text-orange">●</span> Citas resaltadas en color crema son para el día de hoy.
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pulse-animation {
    animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 146, 0, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(255, 146, 0, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 146, 0, 0); }
}
</style>

<?php include '../includes/footer.php'; ?>