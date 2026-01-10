<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: leads.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE leads SET nombre_completo = ?, email = ?, telefono = ?, estado = ?, valor_estimado = ?, urgencia = ?, fecha_cita = ? WHERE id = ?");
    $stmt->execute([$_POST['nombre'], $_POST['email'], $_POST['telefono'], $_POST['estado'], $_POST['valor'], $_POST['urgencia'], $_POST['fecha_cita'], $id]);
    header("Location: leads.php"); exit();
}

$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

include '../includes/header.php';
?>

<style>
    .form-section-title {
        color: #8B5A2B;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #D7CCC8;
        padding-bottom: 5px;
    }
    .input-icon-custom {
        background-color: #EFEBE9 !important;
        border: 1px solid #BCAAA4 !important;
        color: #3E2723 !important;
    }
    .card-expediente {
        border-top: 5px solid #3E2723 !important;
        border-radius: 8px !important;
    }
    .btn-save-custom {
        background-color: #3E2723 !important;
        color: white !important;
        font-weight: bold;
        padding: 10px 25px;
    }
</style>

<div class="page-wrapper">
    <div class="container-xl mt-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card card-expediente shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <h1 class="mb-1" style="color: #3E2723; font-weight: 800;">EXPEDIENTE DEL CLIENTE</h1>
                            <p class="text-muted">Actualice la información jurídica y de contacto para el seguimiento.</p>
                        </div>

                        <form method="POST">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="form-section-title">I. Información Personal y Contacto</h5>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Nombre del Titular</label>
                                    <input type="text" name="nombre" class="form-control form-control-lg" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Correo Electrónico</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-icon-custom">@</span>
                                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Teléfono de Contacto</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-icon-custom">📞</span>
                                        <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($lead['telefono']); ?>">
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <h5 class="form-section-title">II. Detalles del Caso y Seguimiento</h5>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Etapa del Proceso</label>
                                    <select name="estado" class="form-select">
                                        <option value="nuevo" <?php echo ($lead['estado'] == 'nuevo') ? 'selected' : ''; ?>>🆕 Nuevo Ingreso</option>
                                        <option value="contactado" <?php echo ($lead['estado'] == 'contactado') ? 'selected' : ''; ?>>📞 Contactado</option>
                                        <option value="consulta_agendada" <?php echo ($lead['estado'] == 'consulta_agendada') ? 'selected' : ''; ?>>⚖️ Consulta Agendada</option>
                                        <option value="contratado" <?php echo ($lead['estado'] == 'contratado') ? 'selected' : ''; ?>>✅ Contratado</option>
                                        <option value="perdido" <?php echo ($lead['estado'] == 'perdido') ? 'selected' : ''; ?>>❌ Perdido</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Prioridad Jurídica</label>
                                    <select name="urgencia" class="form-select">
                                        <option value="Baja" <?php echo ($lead['urgencia'] == 'Baja') ? 'selected' : ''; ?>>🔵 Baja</option>
                                        <option value="Media" <?php echo ($lead['urgencia'] == 'Media') ? 'selected' : ''; ?>>🟡 Media</option>
                                        <option value="Alta" <?php echo ($lead['urgencia'] == 'Alta') ? 'selected' : ''; ?>>🔴 Alta</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Cuantía Estimada</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-icon-custom">$</span>
                                        <input type="number" name="valor" class="form-control" value="<?php echo $lead['valor_estimado']; ?>">
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold" style="color: #E65100;">📅 Programar Cita en Agenda</label>
                                    <input type="datetime-local" name="fecha_cita" class="form-control" value="<?php echo $lead['fecha_cita'] ? date('Y-m-d\TH:i', strtotime($lead['fecha_cita'])) : ''; ?>">
                                    <small class="text-muted">Si selecciona una fecha, aparecerá automáticamente en el Dashboard.</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <a href="leads.php" class="text-secondary fw-bold">← Volver al listado</a>
                                <button type="submit" class="btn btn-save-custom">ACTUALIZAR EXPEDIENTE</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>