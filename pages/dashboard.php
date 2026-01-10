<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

try {
    $total_leads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn() ?: 0;
    $leads_7d = $pdo->query("SELECT COUNT(*) FROM leads WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn() ?: 0;
    $consultas = $pdo->query("SELECT COUNT(*) FROM leads WHERE estado = 'consulta_agendada'")->fetchColumn() ?: 0;
    $valor_pipeline = $pdo->query("SELECT SUM(valor_estimado) FROM leads")->fetchColumn() ?: 0;

    $stmt = $pdo->query("SELECT estado, COUNT(*) as total FROM leads GROUP BY estado");
    $estados_grafico = [];
    $conteos_grafico = [];
    while ($row = $stmt->fetch()) {
        $estados_grafico[] = ucwords(str_replace('_', ' ', $row['estado']));
        $conteos_grafico[] = $row['total'];
    }

    $ultimos_leads = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC LIMIT 5")->fetchAll();
    $proxima_cita = $pdo->query("SELECT nombre_completo, fecha_cita FROM leads WHERE estado = 'consulta_agendada' AND fecha_cita >= CURDATE() ORDER BY fecha_cita ASC LIMIT 1")->fetch();

} catch (PDOException $e) {
    error_log("Error en Dashboard: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Panel de Control</h2>
        </div>

        <div class="row row-cards mt-2">
            <div class="col-md-3">
                <div class="card p-3 shadow-sm" style="border: 2px solid #A1887F;">
                    <strong><?php echo $total_leads; ?></strong> Total Leads
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 shadow-sm" style="border: 2px solid #A1887F;">
                    <strong>$<?php echo number_format($valor_pipeline, 0); ?></strong> Pipeline
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header">Distribución por Estado</div>
                    <div class="card-body"><canvas id="chart-estados"></canvas></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header">Últimos Casos</div>
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead><tr><th>CLIENTE</th><th>VALOR</th><th>ESTADO</th></tr></thead>
                            <tbody>
                                <?php foreach ($ultimos_leads as $lead): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lead['nombre_completo']); ?></td>
                                    <td>$<?php echo number_format($lead['valor_estimado'], 0); ?></td>
                                    <td><?php echo str_replace('_', ' ', $lead['estado']); ?></td>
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
                    backgroundColor: ['#206bc4', '#f59f00', '#2fb344', '#d63939'],
                    borderWidth: 2
                }]
            }
        });
    });
</script>
<?php include '../includes/footer.php'; ?>