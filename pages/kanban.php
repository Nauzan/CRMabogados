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
            <h2 class="page-title">Pipeline Kanban</h2>
        </div>
        <div class="row row-deck mt-3" style="overflow-x: auto; flex-wrap: nowrap;">
            <?php foreach ($estados as $estado): ?>
            <div class="col-md-3" style="min-width: 280px;">
                <div class="card bg-light border-dashed">
                    <div class="card-header"><h3 class="card-title"><?php echo ucwords(str_replace('_', ' ', $estado)); ?></h3></div>
                    <div class="card-body p-2" style="min-height: 450px;">
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM leads WHERE estado = ?");
                        $stmt->execute([$estado]);
                        while ($lead = $stmt->fetch()):
                        ?>
                        <div class="card mb-2 shadow-sm">
                            <div class="card-body p-2">
                                <div class="fw-bold"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                                <div class="small text-muted">Urgencia: <?php echo $lead['urgencia']; ?></div>
                                <a href="editar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-xs btn-link p-0 mt-1">Ver detalles</a>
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