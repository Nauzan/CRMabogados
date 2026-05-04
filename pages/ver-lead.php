<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: ../index.php"); exit(); }
require_once '../includes/db.php';

$id_lead = $_GET['id'] ?? null;
if (!$id_lead) { header("Location: leads.php"); exit(); }

$mensaje = ""; $tipo_mensaje = "";

// --- LÓGICA DE PROCESAMIENTO (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Registro de Interacción
    if (isset($_POST['nueva_interaccion'])) {
        $tipo = $_POST['tipo_interaccion'];
        $detalle = trim($_POST['detalle']);
        $stmt = $pdo->prepare("INSERT INTO interacciones (lead_id, tipo, detalle) VALUES (?, ?, ?)");
        $stmt->execute([$id_lead, $tipo, $detalle]);
        $mensaje = "✅ Actividad registrada."; $tipo_mensaje = "success";
    }

    // 2. Subida de Documentos
    if (isset($_FILES['documento']) && $_FILES['documento']['error'] === 0) {
        $nombre = $_FILES['documento']['name'];
        $ruta = "../uploads/" . time() . "_" . $nombre;
        if (!is_dir('../uploads')) mkdir('../uploads', 0777, true);
        
        if (move_uploaded_file($_FILES['documento']['tmp_name'], $ruta)) {
            $stmt = $pdo->prepare("INSERT INTO documentos (lead_id, nombre_archivo, ruta) VALUES (?, ?, ?)");
            $stmt->execute([$id_lead, $nombre, $ruta]);
            $mensaje = "📎 Archivo subido con éxito."; $tipo_mensaje = "success";
        }
    }

    // 3. ACTUALIZACIÓN DE DATOS MAESTRO + SINCRONIZACIÓN
    if (isset($_POST['actualizar_datos'])) {
        $nombre = trim($_POST['nombre_completo']);
        $email = trim($_POST['email']);
        $estado_form = $_POST['estado'];
        $tipo_caso = $_POST['tipo_caso'];
        $urgencia = $_POST['urgencia'];
        $valor = $_POST['valor_estimado'];
        $probabilidad = $_POST['probabilidad'];
        $descripcion = trim($_POST['descripcion']);
        $fecha_cita = !empty($_POST['fecha_cita']) ? $_POST['fecha_cita'] : null;

        $estado_final = $estado_form;
        if ($fecha_cita !== null && ($estado_form === 'nuevo' || $estado_form === 'contactado')) {
            $estado_final = 'consulta_agendada';
        }

        try {
            $sql_upd = "UPDATE leads SET nombre_completo=?, email=?, estado=?, tipo_caso=?, urgencia=?, valor_estimado=?, probabilidad=?, descripcion=?, fecha_cita=? WHERE id=?";
            $stmt_upd = $pdo->prepare($sql_upd);
            $stmt_upd->execute([$nombre, $email, $estado_final, $tipo_caso, $urgencia, $valor, $probabilidad, $descripcion, $fecha_cita, $id_lead]);

            if ($estado_final !== $estado_form) {
                $stmt_log = $pdo->prepare("INSERT INTO interacciones (lead_id, tipo, detalle) VALUES (?, 'sistema', ?)");
                $stmt_log->execute([$id_lead, "Sincronización: Estado movido a 'Consulta Agendada' por fecha de cita."]);
            }

            $mensaje = "✅ Información actualizada correctamente.";
            $tipo_mensaje = "success";
        } catch (PDOException $e) {
            $mensaje = "❌ Error: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    }
}

// --- CONSULTAS ---
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id_lead]);
$lead = $stmt->fetch();

$interacciones = $pdo->prepare("SELECT * FROM interacciones WHERE lead_id = ? ORDER BY fecha_creacion DESC");
$interacciones->execute([$id_lead]);
$timeline = $interacciones->fetchAll();

$docs = $pdo->prepare("SELECT * FROM documentos WHERE lead_id = ? ORDER BY fecha_subida DESC");
$docs->execute([$id_lead]);
$documentos = $docs->fetchAll();

include '../includes/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl mt-4">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h2 class="page-title" style="color: #3E2723; font-weight: bold;"><?php echo htmlspecialchars($lead['nombre_completo']); ?></h2>
                <div class="text-muted small">
                    Expediente Jurídico #<?php echo str_pad($lead['id'], 5, "0", STR_PAD_LEFT); ?> | 
                    <?php 
                    $status_color = ($lead['estado'] == 'contratado') ? 'success' : (($lead['estado'] == 'perdido') ? 'red' : 'blue');
                    ?>
                    <span class="badge bg-<?php echo $status_color; ?>-lt"><?php echo strtoupper(str_replace('_', ' ', $lead['estado'])); ?></span>
                </div>
            </div>
            <div class="col-auto">
                <a href="leads.php" class="btn btn-white">Volver al Listado</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible" role="alert">
                <div><?php echo $mensaje; ?></div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-header bg-light"><h3 class="card-title">Acciones de Contacto</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Teléfono registrado:</label>
                            <div class="h3"><?php echo $lead['telefono']; ?></div>
                        </div>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $lead['telefono']); ?>" target="_blank" class="btn btn-success w-100 mb-2">
                            WhatsApp Directo
                        </a>
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modal-interaccion">
                            + Registrar Actividad
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light"><h3 class="card-title">📁 Expediente Digital</h3></div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data" class="mb-3">
                            <input type="file" name="documento" class="form-control form-control-sm mb-2" required>
                            <button type="submit" class="btn btn-sm btn-dark w-100">Subir Documento</button>
                        </form>
                        <div class="list-group list-group-flush">
                            <?php foreach ($documentos as $doc): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="text-truncate" style="max-width: 80%;">
                                        <div class="small fw-bold text-truncate"><?php echo $doc['nombre_archivo']; ?></div>
                                        <div class="text-muted" style="font-size: 0.7rem;"><?php echo date('d/m/y', strtotime($doc['fecha_subida'])); ?></div>
                                    </div>
                                    <a href="<?php echo $doc['ruta']; ?>" download class="btn btn-icon btn-sm btn-ghost-primary">⬇️</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item"><a href="#tabs-timeline" class="nav-link active" data-bs-toggle="tab">🕒 Historial de Actividad</a></li>
                            <li class="nav-item"><a href="#tabs-edit" class="nav-link" data-bs-toggle="tab">⚙️ Editar Expediente</a></li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active show" id="tabs-timeline">
                                <ul class="timeline">
                                    <?php if(empty($timeline)): ?>
                                        <p class="text-center py-4 text-muted small">No hay actividades registradas aún.</p>
                                    <?php endif; ?>
                                    <?php foreach ($timeline as $t): ?>
                                    <li class="timeline-event">
                                        <div class="timeline-event-icon bg-<?php echo ($t['tipo'] == 'llamada') ? 'green' : (($t['tipo'] == 'email') ? 'azure' : (($t['tipo'] == 'sistema') ? 'purple' : 'gray')); ?>">
                                            <?php echo ($t['tipo'] == 'llamada') ? '📞' : (($t['tipo'] == 'email') ? '📧' : '📝'); ?>
                                        </div>
                                        <div class="card timeline-event-card shadow-none border">
                                            <div class="card-body">
                                                <div class="text-muted float-end small"><?php echo date('d M, H:i', strtotime($t['fecha_creacion'])); ?></div>
                                                <h4 class="mb-1 text-capitalize"><?php echo $t['tipo']; ?></h4>
                                                <p class="text-muted mb-0 small"><?php echo htmlspecialchars($t['detalle']); ?></p>
                                            </div>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="tab-pane" id="tabs-edit">
                                <form action="" method="POST" class="row g-3">
                                    <input type="hidden" name="actualizar_datos" value="1">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold small">Nombre Completo</label>
                                        <input type="text" name="nombre_completo" class="form-control" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Email</label>
                                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Rama Jurídica</label>
                                        <select name="tipo_caso" class="form-select">
                                            <option value="civil" <?php echo ($lead['tipo_caso'] == 'civil') ? 'selected' : ''; ?>>Civil</option>
                                            <option value="penal" <?php echo ($lead['tipo_caso'] == 'penal') ? 'selected' : ''; ?>>Penal</option>
                                            <option value="familiar" <?php echo ($lead['tipo_caso'] == 'familiar') ? 'selected' : ''; ?>>Familiar</option>
                                            <option value="laboral" <?php echo ($lead['tipo_caso'] == 'laboral') ? 'selected' : ''; ?>>Laboral</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Estado Actual</label>
                                        <select name="estado" class="form-select">
                                            <option value="nuevo" <?php echo ($lead['estado'] == 'nuevo') ? 'selected' : ''; ?>>Nuevo</option>
                                            <option value="contactado" <?php echo ($lead['estado'] == 'contactado') ? 'selected' : ''; ?>>Contactado</option>
                                            <option value="consulta_agendada" <?php echo ($lead['estado'] == 'consulta_agendada') ? 'selected' : ''; ?>>Consulta Agendada</option>
                                            <option value="contratado" <?php echo ($lead['estado'] == 'contratado') ? 'selected' : ''; ?>>Contratado</option>
                                            <option value="perdido" <?php echo ($lead['estado'] == 'perdido') ? 'selected' : ''; ?>>Perdido</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Urgencia</label>
                                        <select name="urgencia" class="form-select">
                                            <option value="Baja" <?php echo ($lead['urgencia'] == 'Baja') ? 'selected' : ''; ?>>Baja</option>
                                            <option value="Media" <?php echo ($lead['urgencia'] == 'Media') ? 'selected' : ''; ?>>Media</option>
                                            <option value="Alta" <?php echo ($lead['urgencia'] == 'Alta') ? 'selected' : ''; ?>>Alta</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small text-primary">📅 Fecha de Cita</label>
                                        <input type="datetime-local" name="fecha_cita" class="form-control border-primary" 
                                               value="<?php echo $lead['fecha_cita'] ? date('Y-m-d\TH:i', strtotime($lead['fecha_cita'])) : ''; ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Honorarios Proyectados ($)</label>
                                        <input type="number" name="valor_estimado" class="form-control" value="<?php echo $lead['valor_estimado']; ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Probabilidad de Éxito (%)</label>
                                        <input type="number" name="probabilidad" class="form-control" value="<?php echo $lead['probabilidad']; ?>" min="0" max="100">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold small">Descripción de Hechos</label>
                                        <textarea name="descripcion" class="form-control" rows="4"><?php echo htmlspecialchars($lead['descripcion']); ?></textarea>
                                    </div>
                                    <div class="col-12 mt-3 text-end">
                                        <button type="submit" class="btn btn-dark btn-pill px-4">Actualizar Expediente</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="modal-interaccion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="" method="POST" class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Registrar Actividad / Bitácora</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="nueva_interaccion" value="1">
                <div class="mb-3">
                    <label class="form-label">Tipo de Acción</label>
                    <select name="tipo_interaccion" class="form-select">
                        <option value="nota">📝 Nota Interna</option>
                        <option value="llamada">📞 Llamada Realizada</option>
                        <option value="email">📧 Correo Enviado</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Detalle del Evento</label>
                    <textarea name="detalle" class="form-control" rows="4" placeholder="Escriba aquí los avances del caso..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary ms-auto">Registrar en Timeline</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>