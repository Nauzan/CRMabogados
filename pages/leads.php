<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: ../index.php"); exit(); }
require_once '../includes/db.php';

// Consulta de leads
try {
    $stmt = $pdo->query("SELECT * FROM leads ORDER BY fecha_creacion DESC");
    $leads = $stmt->fetchAll();
} catch (PDOException $e) { error_log($e->getMessage()); }

include '../includes/header.php';
?>

<style>
    /* COLORES SÓLIDOS IGUAL AL DASHBOARD */
    .st-nuevo { background-color: #206bc4 !important; color: white !important; }
    .st-contactado { background-color: #d63939 !important; color: white !important; } /* ROJO */
    .st-consulta { background-color: #fd7e14 !important; color: white !important; }
    .st-contratado { background-color: #2fb344 !important; color: white !important; }
    
    .badge-estado { 
        padding: 5px 12px; 
        border-radius: 4px; 
        font-weight: bold; 
        font-size: 0.75rem; 
        text-transform: lowercase;
        border: none;
    }
    .card-leads { border: 2px solid var(--roble) !important; border-radius: 15px !important; }
</style>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: var(--caoba);">Clientes Potenciales (Leads)</h2>
                </div>
                <div class="col-auto">
                    <a href="agregar-lead.php" class="btn btn-primary" style="background-color: #206bc4 !important;">+ Nuevo Lead</a>
                </div>
            </div>
        </div>

        <div class="card card-leads mt-3">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>NOMBRE</th>
                            <th>EMAIL / TELÉFONO</th>
                            <th>ESTADO</th>
                            <th>FECHA</th>
                            <th class="w-1">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $l): 
                            $est = strtolower($l['estado']);
                            $clase = 'bg-secondary';
                            if(strpos($est, 'nuevo') !== false) $clase = 'st-nuevo';
                            elseif(strpos($est, 'contactado') !== false) $clase = 'st-contactado';
                            elseif(strpos($est, 'consulta') !== false) $clase = 'st-consulta';
                            elseif(strpos($est, 'contratado') !== false) $clase = 'st-contratado';
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($l['nombre_completo']); ?></strong></td>
                            <td class="text-muted small">
                                <?php echo htmlspecialchars($l['email']); ?><br>
                                <?php echo htmlspecialchars($l['telefono']); ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $clase; ?> badge-estado">
                                    <?php echo htmlspecialchars($l['estado']); ?>
                                </span>
                            </td>
                            <td>19/12/2025</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="ver-lead.php?id=<?php echo $l['id']; ?>" class="btn btn-white btn-sm">Ver</a>
                                    <a href="borrar-lead.php?id=<?php echo $l['id']; ?>" class="btn btn-outline-danger btn-sm">Borrar</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>