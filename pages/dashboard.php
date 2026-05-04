<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

// --- MÉTRICAS ESTRATÉGICAS ---
$total_leads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn() ?: 0;

// Valor Ponderado (Probabilidad real según etapa)
$valor_ponderado = $pdo->query("
    SELECT SUM(
        CASE 
            WHEN estado = 'nuevo' THEN valor_estimado * 0.10
            WHEN estado = 'contactado' THEN valor_estimado * 0.25
            WHEN estado = 'consulta_agendada' THEN valor_estimado * 0.50
            WHEN estado = 'contratado' THEN valor_estimado * 1.00
            ELSE 0 
        END
    ) FROM leads
")->fetchColumn() ?: 0;

// Tasa de conversión real
$contratados = $pdo->query("SELECT COUNT(*) FROM leads WHERE estado = 'contratado'")->fetchColumn() ?: 0;
$tasa_conversion = ($total_leads > 0) ? ($contratados / $total_leads) * 100 : 0;

// Pipeline total
$valor_pipeline = $pdo->query("SELECT SUM(valor_estimado) FROM leads WHERE estado != 'perdido'")->fetchColumn() ?: 0;

// --- NOTIFICACIÓN DE CITAS PARA HOY ---
$stmt_hoy = $pdo->query("SELECT COUNT(*) FROM leads WHERE DATE(fecha_cita) = CURDATE() AND estado = 'consulta_agendada'");
$total_hoy = $stmt_hoy->fetchColumn() ?: 0;

$stmt_nombres_hoy = $pdo->query("SELECT nombre_completo FROM leads WHERE DATE(fecha_cita) = CURDATE() AND estado = 'consulta_agendada' LIMIT 3");
$lista_hoy = $stmt_nombres_hoy->fetchAll(PDO::FETCH_COLUMN);

// --- DATOS PARA GRÁFICO ---
$counts = $pdo->query("SELECT estado, COUNT(*) as cant FROM leads GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);
$data_grafico = [
    $counts['nuevo'] ?? 0,
    $counts['contactado'] ?? 0,
    $counts['consulta_agendada'] ?? 0,
    $counts['contratado'] ?? 0
];

$ultimos_leads = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC LIMIT 5")->fetchAll();
$proxima_cita = $pdo->query("SELECT nombre_completo, fecha_cita FROM leads WHERE estado = 'consulta_agendada' AND fecha_cita >= CURDATE() ORDER BY fecha_cita ASC LIMIT 1")->fetch();

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Dashboard de Gestión Jurídica</h2>
                    <div class="text-muted small">Estado actual de la firma al <?php echo date('d/m/Y'); ?></div>
                </div>
                <div class="col-auto">
                    <a href="agregar-lead.php" class="btn btn-primary shadow-sm">+ Nuevo Cliente</a>
                </div>
            </div>
        </div>

        <?php if ($total_hoy > 0): ?>
        <div class="alert alert-important alert-warning shadow-sm border-0 d-flex align-items-center mt-3" role="alert">
            <div class="me-3"><span class="avatar bg-warning text-white">🔔</span></div>
            <div>
                <h4 class="mb-1 fw-bold">Tienes <?php echo $total_hoy; ?> consulta(s) para hoy</h4>
                <div class="small">
                    Agendados: <?php echo implode(', ', $lista_hoy); ?><?php echo ($total_hoy > 3) ? ' y otros...' : ''; ?>.
                    <a href="leads.php?filtro=consulta_agendada" class="ms-2 text-dark text-decoration-underline fw-bold">Ver todos</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row row-cards mt-1">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-blue text-white avatar shadow">👥</span></div>
                            <div class="col">
                                <div class="font-weight-bold" style="font-size: 1.1rem;"><?php echo $total_leads; ?></div>
                                <div class="text-muted small">Leads Captados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-green text-white avatar shadow">📈</span></div>
                            <div class="col">
                                <div class="font-weight-bold" style="font-size: 1.1rem;">$<?php echo number_format($valor_ponderado); ?></div>
                                <div class="text-muted small">Valor Ponderado</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-orange text-white avatar shadow">🏆</span></div>
                            <div class="col">
                                <div class="font-weight-bold" style="font-size: 1.1rem;"><?php echo round($tasa_conversion, 1); ?>%</div>
                                <div class="text-muted small">Tasa de Éxito</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto"><span class="bg-azure text-white avatar shadow">💰</span></div>
                            <div class="col">
                                <div class="font-weight-bold" style="font-size: 1.1rem;">$<?php echo number_format($valor_pipeline); ?></div>
                                <div class="text-muted small">Pipeline Bruto</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header"><h3 class="card-title">Salud del Pipeline</h3></div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <canvas id="chart-estados" style="max-height: 220px;"></canvas>
                        
                        <div class="mt-4 p-3 rounded-3" style="background-color: #fdf2f2;">
                            <div class="small fw-bold text-danger mb-1">📅 PRÓXIMA CITA</div>
                            <?php if ($proxima_cita): ?>
                                <div class="fw-bold"><?php echo htmlspecialchars($proxima_cita['nombre_completo']); ?></div>
                                <div class="small text-muted"><?php echo date('d M, H:i', strtotime($proxima_cita['fecha_cita'])); ?></div>
                            <?php else: ?>
                                <div class="small text-muted">No hay citas agendadas</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header d-flex justify-content-between">
                        <h3 class="card-title">Ingresos Recientes</h3>
                        <a href="leads.php" class="small">Ver todos</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-hover">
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
                                <tr onclick="window.location='ver-lead.php?id=<?php echo $lead['id']; ?>'" style="cursor: pointer;">
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                                        <div class="text-muted small"><?php echo ucfirst($lead['tipo_caso']); ?></div>
                                    </td>
                                    <td class="text-muted">$<?php echo number_format($lead['valor_estimado']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($lead['urgencia'] == 'Alta') ? 'danger' : 'warning'; ?>-lt">
                                            <?php echo ucfirst($lead['urgencia']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $colors = [
                                            'nuevo' => 'blue', 
                                            'contactado' => 'azure', 
                                            'consulta_agendada' => 'yellow', 
                                            'contratado' => 'green', 
                                            'perdido' => 'red'
                                        ];
                                        $color = $colors[$lead['estado']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?>-lt">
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
                labels: ['Nuevos', 'Contactados', 'Consultas', 'Cierres'],
                datasets: [{
                    data: <?php echo json_encode($data_grafico); ?>,
                    backgroundColor: ['#206bc4', '#4299e1', '#f59f00', '#2fb344'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 20 } }
                },
                cutout: '70%'
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
