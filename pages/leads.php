<<<<<<< HEAD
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

=======
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

// 1. CAPTURAR FILTROS (Buscador y Dropdowns)
$busqueda = $_GET['buscar'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';

// 2. CONSTRUIR LA CONSULTA SQL DINÁMICA
$sql = "SELECT * FROM leads WHERE 1=1";
$params = [];

if (!empty($busqueda)) {
    $sql .= " AND (nombre_completo LIKE ? OR email LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}

if (!empty($filtro_estado)) {
    $sql .= " AND estado = ?";
    $params[] = $filtro_estado;
}

if (!empty($filtro_tipo)) {
    $sql .= " AND tipo_caso = ?";
    $params[] = $filtro_tipo;
}

$sql .= " ORDER BY fecha_creacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Clientes Potenciales (Leads)</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="agregar-lead.php" class="btn btn-primary">+ Nuevo Lead</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'eliminado'): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="d-flex">
                    <div>✅ El cliente ha sido eliminado de la base de datos.</div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body">
                <form action="" method="GET" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o email..." value="<?php echo htmlspecialchars($busqueda); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="estado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="nuevo" <?php echo $filtro_estado == 'nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                            <option value="contactado" <?php echo $filtro_estado == 'contactado' ? 'selected' : ''; ?>>Contactado</option>
                            <option value="consulta_agendada" <?php echo $filtro_estado == 'consulta_agendada' ? 'selected' : ''; ?>>Consulta Agendada</option>
                            <option value="contratado" <?php echo $filtro_estado == 'contratado' ? 'selected' : ''; ?>>Contratado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="tipo" class="form-select">
                            <option value="">Todos los tipos</option>
                            <option value="civil" <?php echo $filtro_tipo == 'civil' ? 'selected' : ''; ?>>Civil</option>
                            <option value="penal" <?php echo $filtro_tipo == 'penal' ? 'selected' : ''; ?>>Penal</option>
                            <option value="familiar" <?php echo $filtro_tipo == 'familiar' ? 'selected' : ''; ?>>Familiar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-light w-100">Filtrar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email / Teléfono</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($lead['nombre_completo']); ?></strong></td>
                            <td class="small">
                                <?php echo htmlspecialchars($lead['email']); ?><br>
                                <span class="text-muted"><?php echo htmlspecialchars($lead['telefono']); ?></span>
                            </td>
                            <td class="text-capitalize"><?php echo $lead['tipo_caso']; ?></td>
                            <td>
                                <?php
                                $color = 'bg-secondary';
                                if($lead['estado'] == 'nuevo') $color = 'bg-blue';
                                if($lead['estado'] == 'contactado') $color = 'bg-yellow';
                                if($lead['estado'] == 'consulta_agendada') $color = 'bg-orange';
                                if($lead['estado'] == 'contratado') $color = 'bg-green';
                                ?>
                                <span class="badge <?php echo $color; ?> text-white"><?php echo $lead['estado']; ?></span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="ver-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                                    
                                    <a href="eliminar-lead.php?id=<?php echo $lead['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('¿Estás seguro de que deseas eliminar a <?php echo addslashes($lead['nombre_completo']); ?>? Esta acción no se puede deshacer.');">
                                       Borrar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($leads)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No se encontraron clientes con esos filtros.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

>>>>>>> 86b9197 (se crea el repositorio)
<?php include '../includes/footer.php'; ?>