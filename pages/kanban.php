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
            <h2 class="page-title" style="color: #3E2723;">Pipeline de Clientes (Kanban)</h2>
        </div>
        <div class="row row-deck mt-3" style="overflow-x: auto; flex-wrap: nowrap; padding-bottom: 20px;">
            <?php foreach ($estados as $estado): ?>
            <div class="col-3" style="min-width: 300px;">
                <div class="card bg-light border-dashed">
                    <div class="card-header d-flex justify-content-between">
                        <h3 class="card-title"><?php echo ucwords(str_replace('_', ' ', $estado)); ?></h3>
                        <span class="badge bg-blue-lt" id="count-<?php echo $estado; ?>">0</span>
                    </div>
                    <div class="card-body p-2 drag-column" id="<?php echo $estado; ?>" style="min-height: 500px; background: #fcfcfc;">
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM leads WHERE estado = ?");
                        $stmt->execute([$estado]);
                        while ($lead = $stmt->fetch()):
                        ?>
                        <div class="card mb-2 shadow-sm border-0 drag-item" data-id="<?php echo $lead['id']; ?>" style="cursor: grab;">
                            <div class="card-body p-2" style="border-left: 4px solid <?php echo ($lead['urgencia'] == 'Alta') ? '#d63939' : '#f59f00'; ?>;">
                                <div class="fw-bold" style="color: #3E2723;"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                                <div class="text-muted small">$<?php echo number_format($lead['valor_estimado']); ?></div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="small text-muted"><?php echo ucfirst($lead['urgencia']); ?></span>
                                    <a href="editar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-xs btn-link p-0">Ver</a>
                                </div>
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

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.querySelectorAll('.drag-column').forEach(column => {
    new Sortable(column, {
        group: 'shared',
        animation: 150,
        ghostClass: 'bg-blue-lt',
        onEnd: function (evt) {
            const leadId = evt.item.getAttribute('data-id');
            const nuevoEstado = evt.to.id;
            
            // Enviamos el cambio a la base de datos automáticamente
            fetch('actualizar-etapa.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `id=${leadId}&estado=${nuevoEstado}`
            });
        }
    });
});
</script>
<?php include '../includes/footer.php'; ?>