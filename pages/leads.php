<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

// --- LÓGICA PARA ELIMINAR (AGREGADO) ---
if (isset($_GET['delete_id'])) {
    $stmt_del = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $stmt_del->execute([$_GET['delete_id']]);
    header("Location: leads.php?msg=eliminado");
    exit();
}

// --- TAREA 5.4: LÓGICA DE FILTRO POR RANGO DE FECHAS ---
$where = ["1=1"];
$params = [];

// 1. Filtro de búsqueda global (Nombre, Email, Empresa)
if (!empty($_GET['search'])) {
    $where[] = "(nombre_completo LIKE ? OR email LIKE ? OR empresa LIKE ?)";
    $term = "%" . $_GET['search'] . "%";
    $params = array_merge($params, [$term, $term, $term]);
}

// 2. Filtro por Estado
if (!empty($_GET['estado'])) {
    $where[] = "estado = ?";
    $params[] = $_GET['estado'];
}

// 3. Filtro por Rango de Fechas (Inicio y Fin)
if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
    $where[] = "DATE(fecha_creacion) BETWEEN ? AND ?";
    $params[] = $_GET['fecha_inicio'];
    $params[] = $_GET['fecha_fin'];
}

$sql = "SELECT * FROM leads WHERE " . implode(" AND ", $where) . " ORDER BY fecha_creacion DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

// --- CÁLCULO DEL TOTAL PARA EL ENCABEZADO ---
$total_honorarios = array_sum(array_column($leads, 'valor_estimado'));

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Reporte de Expedientes</h2>
                    <div class="text-muted small">
                        Total en honorarios proyectados: <b>$<?php echo number_format($total_honorarios, 2); ?></b>
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-success alert-dismissible mt-3" role="alert">
                <div>El expediente ha sido eliminado correctamente.</div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <div class="card mt-3 shadow-sm border-0">
            <div class="card-body bg-white border-bottom">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Búsqueda</label>
                        <input type="text" name="search" class="form-control" placeholder="Nombre o empresa..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="nuevo" <?php echo ($_GET['estado'] ?? '') == 'nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                            <option value="contratado" <?php echo ($_GET['estado'] ?? '') == 'contratado' ? 'selected' : ''; ?>>Contratado</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Desde</label>
                        <input type="date" name="fecha_inicio" class="form-control" value="<?php echo $_GET['fecha_inicio'] ?? ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Hasta</label>
                        <input type="date" name="fecha_fin" class="form-control" value="<?php echo $_GET['fecha_fin'] ?? ''; ?>">
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">Aplicar Filtros</button>
                        <a href="leads.php" class="btn btn-outline-secondary" title="Limpiar Filtros">♻️</a>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>CLIENTE</th>
                            <th>ESTADO</th>
                            <th>HONORARIOS</th>
                            <th>FECHA REGISTRO</th>
                            <th class="w-1">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($leads) > 0): ?>
                            <?php foreach ($leads as $lead): ?>
                            <tr>
                                <td>
                                    <div class="font-weight-bold"><?php echo htmlspecialchars($lead['nombre_completo']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($lead['email'] ?? 'Sin correo'); ?></div>
                                </td>
                                <td>
                                    <?php $color = ($lead['estado'] == 'contratado') ? 'success' : 'blue'; ?>
                                    <span class="badge bg-<?php echo $color; ?>-lt"><?php echo strtoupper($lead['estado']); ?></span>
                                </td>
                                <td class="font-weight-bold text-dark">
                                    $<?php echo number_format($lead['valor_estimado'] ?? 0, 2); ?>
                                </td>
                                <td class="text-muted">
                                    <span class="text-dark"><?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></span>
                                    <div class="small"><?php echo date('H:i', strtotime($lead['fecha_creacion'])); ?> hrs</div>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="editar-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-white shadow-sm">Ver</a>
                                        <a href="leads.php?delete_id=<?php echo $lead['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('¿Está seguro de eliminar este registro?');">
                                           Borrar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    No se encontraron registros en este rango de fechas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>