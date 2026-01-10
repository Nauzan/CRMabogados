<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../includes/db.php';

// Definimos las etapas del Pipeline tal cual están en tu base de datos
$etapas = ['nuevo', 'contactado', 'consulta_agendada', 'contratado', 'perdido'];

include '../includes/header.php';
?>

<style>
    .kanban-board {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 20px 0;
        align-items: flex-start;
    }
    .kanban-column {
        background: #f4f6fa;
        border-radius: 12px;
        min-width: 300px;
        max-width: 300px;
        min-height: 80vh;
        border: 1px solid #e6e8eb;
    }
    .column-header {
        padding: 15px;
        background: #fff;
        border-radius: 12px 12px 0 0;
        border-bottom: 2px solid var(--roble);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .kanban-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-left: 5px solid #ccc;
        cursor: pointer;
    }
    .urg-alta { border-left-color: #d63939; }
    .urg-media { border-left-color: #f59f00; }
    .urg-baja { border-left-color: #74b816; }
    
    .card-value { color: #2fb344; font-weight: bold; font-size: 0.9rem; }
    
    /* Estilo visual para cuando arrastras */
    .sortable-ghost { opacity: 0.4; background-color: #e2eafc !important; }
</style>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <h2 class="page-title" style="color: var(--caoba); font-weight: bold;">Pipeline de Clientes (Kanban)</h2>
        </div>

        <div class="kanban-board">
            <?php foreach ($etapas as $etapa): 
                $stmt = $pdo->prepare("SELECT * FROM leads WHERE estado = ?");
                $stmt->execute([$etapa]);
                $leads_etapa = $stmt->fetchAll();
                
                $total_columna = 0;
                foreach($leads_etapa as $l) $total_columna += $l['valor_estimado'];
            ?>
            <div class="kanban-column" data-etapa="<?php echo $etapa; ?>">
                <div class="column-header">
                    <h3 class="m-0" style="font-size: 1rem; text-transform: capitalize;">
                        <?php echo str_replace('_', ' ', $etapa); ?>
                    </h3>
                    <span class="badge bg-blue-lt">$<?php echo number_format($total_columna, 0); ?></span>
                </div>
                
                <div class="column-body" style="min-height: 100px;">
                    <?php foreach ($leads_etapa as $lead): 
                        $urg = strtolower($lead['urgencia']);
                        $clase_urg = ($urg == 'alta') ? "urg-alta" : (($urg == 'media') ? "urg-media" : "urg-baja");
                    ?>
                    <div class="kanban-card <?php echo $clase_urg; ?>" data-id="<?php echo $lead['id']; ?>">
                        <div class="fw-bold mb-1"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="card-value">$<?php echo number_format($lead['valor_estimado'], 0); ?></span>
                            <small class="text-muted"><?php echo ucfirst($lead['urgencia']); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.querySelectorAll('.column-body').forEach(column => {
    new Sortable(column, {
        group: 'kanban',
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd: function (evt) {
            const leadId = evt.item.getAttribute('data-id');
            const nuevaEtapa = evt.to.closest('.kanban-column').getAttribute('data-etapa');
            
            const datos = new FormData();
            datos.append('id', leadId);
            datos.append('etapa', nuevaEtapa);

            fetch('actualizar-etapa.php', {
                method: 'POST',
                body: datos
            })
            .then(res => res.text())
            .then(txt => {
                console.log("Servidor responde: " + txt);
            });
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>