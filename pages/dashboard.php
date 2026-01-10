<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

// Consultas para KPIs y Datos
$total_leads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn() ?: 0;
$valor_pipeline = $pdo->query("SELECT SUM(valor_estimado) FROM leads")->fetchColumn() ?: 0;
$consultas = $pdo->query("SELECT COUNT(*) FROM leads WHERE estado = 'consulta_agendada'")->fetchColumn() ?: 0;
$nuevos_7d = $pdo->query("SELECT COUNT(*) FROM leads WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn() ?: 0;

$ultimos_leads = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC LIMIT 5")->fetchAll();

// Consulta para la sección de Agenda (Próxima Cita)
$proxima_cita = $pdo->query("SELECT nombre_completo, fecha_cita FROM leads WHERE estado = 'consulta_agendada' AND fecha_cita >= CURDATE() ORDER BY fecha_cita ASC LIMIT 1")->fetch();

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Panel de Control</h2>
                </div>
                <div class="col-auto">
                    <a href="agregar-lead.php" class="btn btn-primary">+ Nuevo Lead</a>
                </div>
            </div>
        </div>

        <div class="row row-cards mt-2">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm" style="border-left: 4px solid #206bc4;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-blue text-white avatar">👥</span></div>
                            <div class="col"><div class="font-weight-medium"><?php echo $total_leads; ?> Total Leads</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm" style="border-left: 4px solid #2fb344;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-green text-white avatar">💰</span></div>
                            <div class="col"><div class="font-weight-medium">$<?php echo number_format($valor_pipeline); ?> Pipeline</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm" style="border-left: 4px solid #f59f00;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-yellow text-white avatar">📅</span></div>
                            <div class="col"><div class="font-weight-medium"><?php echo $consultas; ?> Consultas</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm" style="border-left: 4px solid #d63939;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-red text-white avatar">🔥</span></div>
                            <div class="col"><div class="font-weight-medium"><?php echo $nuevos_7d; ?> Nuevos (7d)</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header"><h3 class="card-title">Distribución por Estado</h3></div>
                    <div class="card-body"><canvas id="chart-estados" style="max-height: 250px;"></canvas></div>
                </div>
                
                <div class="card mt-3 shadow-sm border-0" style="background-color: #FFF3E0;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="me-2">📅</span>
                            <strong style="color: #E65100;">Próxima Cita</strong>
                        </div>
                        <?php if ($proxima_cita): ?>
                            <div class="d-flex align-items-center">
                                <h2 class="mb-0 me-3" style="color: #EF6C00; font-weight: bold;">08:30</h2>
                                <div>
                                    <div class="font-weight-bold text-dark"><?php echo htmlspecialchars($proxima_cita['nombre_completo']); ?></div>
                                    <div class="small text-muted"><?php echo date('d/m/Y', strtotime($proxima_cita['fecha_cita'])); ?></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-muted small">Sin citas pendientes.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header"><h3 class="card-title">Últimos Casos</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>CLIENTE</th>
                                    <th>VALOR</th>
                                    <th>URGENCIA</th>
                                    <th>ESTADO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos_leads as $lead): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lead['nombre_completo']); ?></td>
                                    <td class="text-muted">$<?php echo number_format($lead['valor_estimado']); ?></td>
                                    <td>
                                        <span class="text-<?php echo ($lead['urgencia'] == 'Alta') ? 'danger' : 'warning'; ?> font-weight-bold">
                                            • <?php echo ucfirst($lead['urgencia']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo ($lead['estado'] == 'contratado') ? 'bg-danger' : 'bg-warning'; ?> text-white">
                                            <?php echo strtoupper(str_replace('_', ' ', $lead['estado'])); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Chart(document.getElementById('chart-estados'), {
            type: 'doughnut',
            data: {
                labels: ['Contratado', 'Consulta', 'Otros'],
                datasets: [{
                    data: [40, 30, 30],
                    backgroundColor: ['#206bc4', '#E65100', '#D32F2F']
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    });
</script>
<?php include '../includes/footer.php'; ?>