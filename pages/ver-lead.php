<<<<<<< HEAD
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

$mensaje = "";
$tipo_mensaje = "";

// 1. OBTENER LOS DATOS DEL LEAD POR ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: leads.php");
    exit();
}

$id_lead = $_GET['id'];

// 2. PROCESAR ACTUALIZACIÓN (Si se envía el formulario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $estado = $_POST['estado'];
    $tipo_caso = $_POST['tipo_caso'];
    $descripcion = trim($_POST['descripcion']);
    // Nueva variable para la cita: si viene vacío, lo guardamos como NULL
    $fecha_cita = !empty($_POST['fecha_cita']) ? $_POST['fecha_cita'] : null;

    try {
        // Actualizamos la consulta incluyendo fecha_cita
        $sql_update = "UPDATE leads SET nombre_completo = ?, email = ?, estado = ?, tipo_caso = ?, descripcion = ?, fecha_cita = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([$nombre, $email, $estado, $tipo_caso, $descripcion, $fecha_cita, $id_lead]);
        
        $mensaje = "✅ Información actualizada correctamente.";
        $tipo_mensaje = "success";
    } catch (PDOException $e) {
        $mensaje = "❌ Error al actualizar: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// 3. CONSULTAR DATOS ACTUALES PARA MOSTRARLOS
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id_lead]);
$lead = $stmt->fetch();

if (!$lead) {
    die("El cliente no existe.");
}

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Detalle del Cliente: <?php echo htmlspecialchars($lead['nombre_completo']); ?></h2>
                <div class="text-muted mt-1">Registrado el <?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></div>
            </div>
            <div class="col-auto ms-auto">
                <a href="leads.php" class="btn btn-light">Volver a la lista</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible" role="alert">
                <div><?php echo $mensaje; ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-md-8">
                <form action="" method="POST" class="card">
                    <div class="card-header"><h3 class="card-title">Editar Información</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estado Actual (Pipeline)</label>
                                <select name="estado" class="form-select">
                                    <option value="nuevo" <?php if($lead['estado'] == 'nuevo') echo 'selected'; ?>>Nuevo</option>
                                    <option value="contactado" <?php if($lead['estado'] == 'contactado') echo 'selected'; ?>>Contactado</option>
                                    <option value="consulta_agendada" <?php if($lead['estado'] == 'consulta_agendada') echo 'selected'; ?>>Consulta Agendada</option>
                                    <option value="contratado" <?php if($lead['estado'] == 'contratado') echo 'selected'; ?>>Contratado</option>
                                    <option value="perdido" <?php if($lead['estado'] == 'perdido') echo 'selected'; ?>>Perdido</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipo de Caso</label>
                                <select name="tipo_caso" class="form-select text-capitalize">
                                    <option value="civil" <?php if($lead['tipo_caso'] == 'civil') echo 'selected'; ?>>Civil</option>
                                    <option value="penal" <?php if($lead['tipo_caso'] == 'penal') echo 'selected'; ?>>Penal</option>
                                    <option value="familiar" <?php if($lead['tipo_caso'] == 'familiar') echo 'selected'; ?>>Familiar</option>
                                    <option value="laboral" <?php if($lead['tipo_caso'] == 'laboral') echo 'selected'; ?>>Laboral</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-primary"><strong>📅 Agendar Consulta</strong></label>
                                <input type="datetime-local" name="fecha_cita" class="form-control" 
                                       value="<?php echo $lead['fecha_cita'] ? date('Y-m-d\TH:i', strtotime($lead['fecha_cita'])) : ''; ?>">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Notas y Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="5"><?php echo htmlspecialchars($lead['descripcion']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Contacto</div>
                        <div class="h3 mb-3"><?php echo htmlspecialchars($lead['telefono']); ?></div>
                        
                        <div class="subheader">Cita Programada</div>
                        <div class="h3 mb-3">
                            <?php 
                                echo $lead['fecha_cita'] 
                                ? date('d/m/Y - H:i', strtotime($lead['fecha_cita'])) 
                                : '<span class="text-muted small">Sin cita pendiente</span>'; 
                            ?>
                        </div>

                        <div class="subheader">Origen</div>
                        <div class="h3 mb-3 text-capitalize"><?php echo htmlspecialchars($lead['fuente']); ?></div>
                        <hr>
                        <div class="alert alert-info">
                            Al agendar una cita, aparecerá automáticamente en tu <strong>Agenda de Consultas</strong>.
                        </div>
                    </div>
                </div>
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

$mensaje = "";
$tipo_mensaje = "";

// 1. OBTENER LOS DATOS DEL LEAD POR ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: leads.php");
    exit();
}

$id_lead = $_GET['id'];

// 2. PROCESAR ACTUALIZACIÓN (Si se envía el formulario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $estado = $_POST['estado'];
    $tipo_caso = $_POST['tipo_caso'];
    $descripcion = trim($_POST['descripcion']);
    // Nueva variable para la cita: si viene vacío, lo guardamos como NULL
    $fecha_cita = !empty($_POST['fecha_cita']) ? $_POST['fecha_cita'] : null;

    try {
        // Actualizamos la consulta incluyendo fecha_cita
        $sql_update = "UPDATE leads SET nombre_completo = ?, email = ?, estado = ?, tipo_caso = ?, descripcion = ?, fecha_cita = ? WHERE id = ?";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([$nombre, $email, $estado, $tipo_caso, $descripcion, $fecha_cita, $id_lead]);
        
        $mensaje = "✅ Información actualizada correctamente.";
        $tipo_mensaje = "success";
    } catch (PDOException $e) {
        $mensaje = "❌ Error al actualizar: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// 3. CONSULTAR DATOS ACTUALES PARA MOSTRARLOS
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id_lead]);
$lead = $stmt->fetch();

if (!$lead) {
    die("El cliente no existe.");
}

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Detalle del Cliente: <?php echo htmlspecialchars($lead['nombre_completo']); ?></h2>
                <div class="text-muted mt-1">Registrado el <?php echo date('d/m/Y', strtotime($lead['fecha_creacion'])); ?></div>
            </div>
            <div class="col-auto ms-auto">
                <a href="leads.php" class="btn btn-light">Volver a la lista</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible" role="alert">
                <div><?php echo $mensaje; ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-md-8">
                <form action="" method="POST" class="card">
                    <div class="card-header"><h3 class="card-title">Editar Información</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estado Actual (Pipeline)</label>
                                <select name="estado" class="form-select">
                                    <option value="nuevo" <?php if($lead['estado'] == 'nuevo') echo 'selected'; ?>>Nuevo</option>
                                    <option value="contactado" <?php if($lead['estado'] == 'contactado') echo 'selected'; ?>>Contactado</option>
                                    <option value="consulta_agendada" <?php if($lead['estado'] == 'consulta_agendada') echo 'selected'; ?>>Consulta Agendada</option>
                                    <option value="contratado" <?php if($lead['estado'] == 'contratado') echo 'selected'; ?>>Contratado</option>
                                    <option value="perdido" <?php if($lead['estado'] == 'perdido') echo 'selected'; ?>>Perdido</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipo de Caso</label>
                                <select name="tipo_caso" class="form-select text-capitalize">
                                    <option value="civil" <?php if($lead['tipo_caso'] == 'civil') echo 'selected'; ?>>Civil</option>
                                    <option value="penal" <?php if($lead['tipo_caso'] == 'penal') echo 'selected'; ?>>Penal</option>
                                    <option value="familiar" <?php if($lead['tipo_caso'] == 'familiar') echo 'selected'; ?>>Familiar</option>
                                    <option value="laboral" <?php if($lead['tipo_caso'] == 'laboral') echo 'selected'; ?>>Laboral</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-primary"><strong>📅 Agendar Consulta</strong></label>
                                <input type="datetime-local" name="fecha_cita" class="form-control" 
                                       value="<?php echo $lead['fecha_cita'] ? date('Y-m-d\TH:i', strtotime($lead['fecha_cita'])) : ''; ?>">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Notas y Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="5"><?php echo htmlspecialchars($lead['descripcion']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Contacto</div>
                        <div class="h3 mb-3"><?php echo htmlspecialchars($lead['telefono']); ?></div>
                        
                        <div class="subheader">Cita Programada</div>
                        <div class="h3 mb-3">
                            <?php 
                                echo $lead['fecha_cita'] 
                                ? date('d/m/Y - H:i', strtotime($lead['fecha_cita'])) 
                                : '<span class="text-muted small">Sin cita pendiente</span>'; 
                            ?>
                        </div>

                        <div class="subheader">Origen</div>
                        <div class="h3 mb-3 text-capitalize"><?php echo htmlspecialchars($lead['fuente']); ?></div>
                        <hr>
                        <div class="alert alert-info">
                            Al agendar una cita, aparecerá automáticamente en tu <strong>Agenda de Consultas</strong>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

>>>>>>> 86b9197 (se crea el repositorio)
<?php include '../includes/footer.php'; ?>