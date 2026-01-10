<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$estados = ['nuevo', 'contactado', 'consulta_agendada', 'contratado', 'perdido'];
include '../includes/header.php';
?>
<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <h2 class="page-title">Pipeline de Casos (Kanban)</h2>
        </div>
        <div class="row row-deck mt-3">
            <?php foreach ($estados as $estado): ?>
            <div class="col-md-2" style="min-width: 250px;">
                <div class="card bg-light">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo ucwords(str_replace('_', ' ', $estado)); ?></h3>
                    </div>
                    <div class="card-body p-2" id="column-<?php echo $estado; ?>" style="min-height: 500px;">
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM leads WHERE estado = ?");
                        $stmt->execute([$estado]);
                        while ($lead = $stmt->fetch()):
                        ?>
                        <div class="card mb-2 shadow-sm border-0">
                            <div class="card-body p-2">
                                <div class="fw-bold"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                                <div class="text-muted small">$<?php echo number_format($lead['valor_estimado']); ?></div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>