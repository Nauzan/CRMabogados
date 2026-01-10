<<<<<<< HEAD
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

// 1. Lógica de Base de Datos (Corregida para sincronizar con Kanban)
try {
    $total_leads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn() ?: 0;
    $leads_7d = $pdo->query("SELECT COUNT(*) FROM leads WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn() ?: 0;
    
    // CORRECCIÓN 1: Buscamos el estado exacto 'consulta_agendada' para el KPI de arriba
    $consultas = $pdo->query("SELECT COUNT(*) FROM leads WHERE estado = 'consulta_agendada'")->fetchColumn() ?: 0;
    
    $valor_pipeline = $pdo->query("SELECT SUM(valor_estimado) FROM leads")->fetchColumn() ?: 0;

    // CORRECCIÓN 2: Obtenemos estados y limpiamos los nombres para el gráfico
    $stmt = $pdo->query("SELECT estado, COUNT(*) as total FROM leads GROUP BY estado");
    $estados_grafico = [];
    $conteos_grafico = [];
    while ($row = $stmt->fetch()) {
        // Quitamos los guiones bajos solo para que el gráfico se vea bien
        $estados_grafico[] = ucwords(str_replace('_', ' ', $row['estado']));
        $conteos_grafico[] = $row['total'];
    }

    $ultimos_leads = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC LIMIT 5")->fetchAll();
    
    // Mantenemos tu sección de Próxima Cita intacta
    $proxima_cita = $pdo->query("SELECT nombre_completo, fecha_cita FROM leads WHERE estado = 'consulta_agendada' AND fecha_cita >= CURDATE() ORDER BY fecha_cita ASC LIMIT 1")->fetch();

} catch (PDOException $e) {
    error_log("Error en Dashboard: " . $e->getMessage());
}

include '../includes/header.php';
?>

<style>
    .kpi-card { border: 2px solid var(--roble) !important; border-radius: 12px !important; background: white; }
    .kpi-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 15px; color: white; font-weight: bold; }
    .section-card { border: 2px solid var(--roble) !important; border-radius: 15px !important; overflow: hidden; }
    
    .st-nuevo { background-color: #206bc4 !important; color: white !important; }
    .st-contactado { background-color: #d63939 !important; color: white !important; }
    .st-consulta { background-color: #fd7e14 !important; color: white !important; }
    .st-contratado { background-color: #2fb344 !important; color: white !important; }
    
    .prioridad-alta { color: #d63939; font-weight: bold; }
    .prioridad-media { color: #f59f00; font-weight: bold; }
    
    .badge-estado { padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 0.7rem; text-transform: uppercase; border: none; }
</style>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: var(--caoba); font-weight: bold;">Panel de Control</h2>
                </div>
                <div class="col-auto">
                    <a href="agregar-lead.php" class="btn btn-primary" style="background-color: #206bc4 !important; border:none;">+ Nuevo Lead</a>
                </div>
            </div>
        </div>

        <div class="row row-cards mt-2">
            <div class="col-md-3">
                <div class="card kpi-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="kpi-icon st-nuevo">👥</div>
                        <div><strong><?php echo $total_leads; ?></strong> Total Leads</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card kpi-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="kpi-icon st-contratado">💰</div>
                        <div><strong>$<?php echo number_format($valor_pipeline, 0); ?></strong> Pipeline</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card kpi-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="kpi-icon st-consulta">📅</div>
                        <div><strong><?php echo $consultas; ?></strong> Consultas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card kpi-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="kpi-icon st-contactado">🔥</div>
                        <div><strong><?php echo $leads_7d; ?></strong> Nuevos (7d)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-5">
                <div class="card section-card shadow-sm">
                    <div class="card-header bg-white"><h3 class="card-title">Distribución por Estado</h3></div>
                    <div class="card-body" style="min-height: 300px;">
                        <canvas id="chart-estados"></canvas>
                    </div>
                </div>

                <div class="card mt-3" style="background-color: #FFF5ED; border: 1px solid #FAD7A0; border-radius: 12px;">
                    <div class="card-body">
                        <h4 style="color: #A0522D; margin-bottom: 15px;">🗓️ Próxima Cita</h4>
                        <?php if($proxima_cita): ?>
                        <div class="d-flex align-items-center">
                            <div class="me-3"><strong style="font-size: 1.2rem; color: #fd7e14;"><?php echo date('H:i', strtotime($proxima_cita['fecha_cita'])); ?></strong></div>
                            <div>
                                <strong><?php echo htmlspecialchars($proxima_cita['nombre_completo']); ?></strong><br>
                                <small class="text-muted"><?php echo date('d/m/Y', strtotime($proxima_cita['fecha_cita'])); ?></small>
                            </div>
                        </div>
                        <?php else: ?>
                            <p class="text-muted small m-0">Sin citas pendientes.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card section-card shadow-sm">
                    <div class="card-header bg-white"><h3 class="card-title">Últimos Casos</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead>
                                <tr style="background: #fdfaf8;">
                                    <th>CLIENTE</th><th>VALOR</th><th>URGENCIA</th><th>ESTADO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos_leads as $lead): 
                                    $est = strtolower($lead['estado']);
                                    $urg = strtolower($lead['urgencia']);
                                    $clase_estado = 'bg-secondary';
                                    if(strpos($est, 'nuevo') !== false) $clase_estado = 'st-nuevo';
                                    elseif(strpos($est, 'contactado') !== false) $clase_estado = 'st-contactado';
                                    elseif(strpos($est, 'consulta') !== false) $clase_estado = 'st-consulta';
                                    elseif(strpos($est, 'contratado') !== false) $clase_estado = 'st-contratado';
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($lead['nombre_completo']); ?></strong></td>
                                    <td>$<?php echo number_format($lead['valor_estimado'], 0); ?></td>
                                    <td class="<?php echo ($urg == 'alta') ? 'prioridad-alta' : 'prioridad-media'; ?>">
                                        • <?php echo ucfirst($lead['urgencia']); ?>
                                    </td>
                                    <td><span class="badge <?php echo $clase_estado; ?> badge-estado"><?php echo str_replace('_', ' ', $lead['estado']); ?></span></td>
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
        const ctx = document.getElementById('chart-estados').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($estados_grafico); ?>,
                datasets: [{
                    data: <?php echo json_encode($conteos_grafico); ?>,
                    backgroundColor: ['#206bc4', '#f59f00', '#2fb344', '#d63939', '#626976'],
                    borderWidth: 4,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    });
</script>
=======
<?php
session_start();

// 1. SEGURIDAD: Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

try {
    // --- CONSULTAS PARA CONTADORES ---
    $totalLeads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
    $leadsNuevos = $pdo->query("SELECT COUNT(*) FROM leads WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
    $consultasAgendadas = $pdo->query("SELECT COUNT(*) FROM leads WHERE estado = 'consulta_agendada'")->fetchColumn();

    // --- CONSULTA PARA EL GRÁFICO (Sprint 8) ---
    $stmtGrafico = $pdo->query("SELECT estado, COUNT(*) as cantidad FROM leads GROUP BY estado");
    $dataGrafico = $stmtGrafico->fetchAll();

    $labels = [];
    $counts = [];
    foreach ($dataGrafico as $row) {
        $labels[] = ucfirst($row['estado']);
        $counts[] = $row['cantidad'];
    }

    // --- CONSULTA PARA PRÓXIMAS CITAS (Sprint 9) ---
    // Traemos las 3 citas más cercanas que aún no han pasado
    $stmtCitas = $pdo->query("SELECT id, nombre_completo, fecha_cita FROM leads WHERE fecha_cita >= NOW() ORDER BY fecha_cita ASC LIMIT 3");
    $proximasCitas = $stmtCitas->fetchAll();

    // --- ÚLTIMOS 5 LEADS PARA LA TABLA ---
    $stmtUltimos = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC LIMIT 5");
    $ultimosLeads = $stmtUltimos->fetchAll();

} catch (PDOException $e) {
    $error_db = "Error: " . $e->getMessage();
}

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Panel de Control</h2>
                <div class="text-muted mt-1">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?></div>
            </div>
            <div class="col-auto ms-auto">
                <a href="agregar-lead.php" class="btn btn-primary">+ Nuevo Lead</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <div class="row row-cards mb-4">
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-primary text-white avatar"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg></span>
                            <div class="ms-3"><div class="font-weight-medium"><?php echo $totalLeads; ?> Total Leads</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-green text-white avatar"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg></span>
                            <div class="ms-3"><div class="font-weight-medium"><?php echo $leadsNuevos; ?> Nuevos (7d)</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-warning text-white avatar"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" /></svg></span>
                            <div class="ms-3"><div class="font-weight-medium"><?php echo $consultasAgendadas; ?> Consultas</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5">
                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Distribución por Estado</h3></div>
                    <div class="card-body"><canvas id="chartLeads" style="max-height: 250px;"></canvas></div>
                </div>

                <div class="card">
                    <div class="card-header bg-orange-lt text-orange"><h3 class="card-title">📅 Próximas Citas</h3></div>
                    <div class="list-group list-group-flush">
                        <?php if(empty($proximasCitas)): ?>
                            <div class="list-group-item text-muted text-center py-3">No hay citas pendientes</div>
                        <?php else: ?>
                            <?php foreach($proximasCitas as $cita): ?>
                                <a href="ver-lead.php?id=<?php echo $cita['id']; ?>" class="list-group-item list-group-item-action">
                                    <div class="row align-items-center">
                                        <div class="col-auto"><strong><?php echo date('H:i', strtotime($cita['fecha_cita'])); ?></strong></div>
                                        <div class="col text-truncate">
                                            <span class="text-body d-block"><?php echo htmlspecialchars($cita['nombre_completo']); ?></span>
                                            <small class="text-muted d-block"><?php echo date('d/m/Y', strtotime($cita['fecha_cita'])); ?></small>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Últimos Clientes</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>Nombre</th><th>Estado</th><th>Fecha</th></tr></thead>
                            <tbody>
                                <?php foreach ($ultimosLeads as $lead): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lead['nombre_completo']); ?></td>
                                    <td><span class="badge bg-blue-lt"><?php echo $lead['estado']; ?></span></td>
                                    <td><?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-center"><a href="leads.php">Ver todos los clientes</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartLeads').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: ['#206bc4', '#f59f00', '#2fb344', '#d63939', '#626976'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

>>>>>>> 86b9197 (se crea el repositorio)
<?php include '../includes/footer.php'; ?>