<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: leads.php"); exit(); }

// --- TAREA 3.4: VALIDACIÓN Y LIMPIEZA BACKEND ---
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $empresa = trim($_POST['empresa']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telefono = trim($_POST['telefono']);
    $estado = $_POST['estado'];
    $tipo_caso = $_POST['tipo_caso'] ?? '';
    $valor = floatval($_POST['valor']);
    $probabilidad = intval($_POST['probabilidad']);
    $urgencia = $_POST['urgencia'];
    $fecha_cita = $_POST['fecha_cita'];

    if (empty($nombre)) { $errores[] = "El nombre del titular es obligatorio."; }
    
    if (empty($errores)) {
        // El UPDATE incluye la nueva columna de fecha_cita para la Tarea 4
        $sql = "UPDATE leads SET 
                nombre_completo = ?, empresa = ?, email = ?, telefono = ?, 
                estado = ?, tipo_caso = ?, valor_estimado = ?, probabilidad = ?, 
                urgencia = ?, fecha_cita = ? WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nombre, $empresa, $email, $telefono, 
            $estado, $tipo_caso, $valor, $probabilidad, 
            $urgencia, $fecha_cita, $id
        ]);
        
        header("Location: leads.php?msg=success"); 
        exit();
    }
}

$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

include '../includes/header.php';
?>

<style>
    .form-section-title { color: #8B5A2B; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem; margin-bottom: 1.5rem; border-bottom: 2px solid #D7CCC8; padding-bottom: 5px; }
    .input-icon-custom { background-color: #EFEBE9 !important; border: 1px solid #BCAAA4 !important; color: #3E2723 !important; }
    .card-expediente { border-top: 5px solid #3E2723 !important; border-radius: 8px !important; }
    .btn-save-custom { background-color: #3E2723 !important; color: white !important; font-weight: bold; padding: 10px 25px; }
</style>

<div class="page-wrapper">
    <div class="container-xl mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger shadow-sm mb-4">
                        <ul class="mb-0"><?php foreach ($errores as $error): ?><li><?php echo $error; ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <div class="card card-expediente shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <h1 class="mb-1" style="color: #3E2723; font-weight: 800;">EXPEDIENTE DEL CLIENTE</h1>
                            <p class="text-muted">Gestión Jurídica y Automatización de Citas (Tarea 4.2).</p>
                        </div>

                        <form method="POST" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="form-section-title">I. Información Personal y Empresa</h5>
                                </div>
                                <div class="col-md-7 mb-4">
                                    <label class="form-label fw-bold">Nombre del Titular / Cliente</label>
                                    <input type="text" name="nombre" class="form-control form-control-lg" value="<?php echo htmlspecialchars($lead['nombre_completo']); ?>" required>
                                </div>
                                <div class="col-md-5 mb-4">
                                    <label class="form-label fw-bold">Empresa / Razón Social</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-icon-custom">🏢</span>
                                        <input type="text" name="empresa" class="form-control form-control-lg" value="<?php echo htmlspecialchars($lead['empresa'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lead['email']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold">Teléfono de Contacto</label>
                                    <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($lead['telefono']); ?>" required>
                                </div>

                                <div class="col-12 mt-4">
                                    <h5 class="form-section-title">II. Clasificación Jurídica y Comercial</h5>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Tipo de Proceso</label>
                                    <select name="tipo_caso" class="form-select" required>
                                        <option value="Laboral" <?php echo ($lead['tipo_caso'] == 'Laboral') ? 'selected' : ''; ?>>📁 Laboral</option>
                                        <option value="Civil" <?php echo ($lead['tipo_caso'] == 'Civil') ? 'selected' : ''; ?>>📁 Civil</option>
                                        <option value="Penal" <?php echo ($lead['tipo_caso'] == 'Penal') ? 'selected' : ''; ?>>📁 Penal</option>
                                        <option value="Familiar" <?php echo ($lead['tipo_caso'] == 'Familiar') ? 'selected' : ''; ?>>📁 Familiar</option>
                                        <option value="Administrativo" <?php echo ($lead['tipo_caso'] == 'Administrativo') ? 'selected' : ''; ?>>📁 Administrativo</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Etapa</label>
                                    <select name="estado" id="estadoSelect" class="form-select" required>
                                        <option value="nuevo" <?php echo ($lead['estado'] == 'nuevo') ? 'selected' : ''; ?>>🆕 Nuevo Ingreso</option>
                                        <option value="contactado" <?php echo ($lead['estado'] == 'contactado') ? 'selected' : ''; ?>>📞 Contactado</option>
                                        <option value="consulta_agendada" <?php echo ($lead['estado'] == 'consulta_agendada') ? 'selected' : ''; ?>>⚖️ Consulta Agendada</option>
                                        <option value="contratado" <?php echo ($lead['estado'] == 'contratado') ? 'selected' : ''; ?>>✅ Contratado</option>
                                        <option value="perdido" <?php echo ($lead['estado'] == 'perdido') ? 'selected' : ''; ?>>❌ Perdido</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Prioridad / Urgencia</label>
                                    <select name="urgencia" class="form-select" required>
                                        <option value="Baja" <?php echo ($lead['urgencia'] == 'Baja') ? 'selected' : ''; ?>>🔵 Baja</option>
                                        <option value="Media" <?php echo ($lead['urgencia'] == 'Media') ? 'selected' : ''; ?>>🟡 Media</option>
                                        <option value="Alta" <?php echo ($lead['urgencia'] == 'Alta') ? 'selected' : ''; ?>>🔴 Alta</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mt-4">
                                    <label class="form-label fw-bold">Cuantía Estimada ($)</label>
                                    <input type="number" name="valor" class="form-control form-control-lg" value="<?php echo $lead['valor_estimado']; ?>" required>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label class="form-label fw-bold">Probabilidad de Cierre (%)</label>
                                    <input type="range" name="probabilidad" id="probabilidadSlider" class="form-range" min="0" max="100" step="10" value="<?php echo $lead['probabilidad'] ?? 10; ?>" oninput="this.nextElementSibling.value = this.value + '%'">
                                    <output class="fw-bold text-primary" id="probabilidadOutput"><?php echo $lead['probabilidad'] ?? 10; ?>%</output>
                                </div>
                                
                                <div class="col-md-12 mb-4 mt-3">
                                    <label class="form-label fw-bold" style="color: #E65100;">📅 Programar Cita Jurídica (Sincronización Agenda)</label>
                                    <input type="datetime-local" name="fecha_cita" id="fechaCitaInput" class="form-control" value="<?php echo $lead['fecha_cita'] ? date('Y-m-d\TH:i', strtotime($lead['fecha_cita'])) : ''; ?>">
                                    <small class="text-muted">Al asignar una fecha, el sistema marcará automáticamente el estado como "Consulta Agendada".</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <a href="leads.php" class="text-secondary fw-bold text-decoration-none">← Cancelar</a>
                                <button type="submit" class="btn btn-save-custom shadow">ACTUALIZAR EXPEDIENTE</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// VARIABLES GLOBALES
const estadoSelect = document.getElementById('estadoSelect');
const probSlider = document.getElementById('probabilidadSlider');
const probOutput = document.getElementById('probabilidadOutput');
const fechaCitaInput = document.getElementById('fechaCitaInput');

// --- TAREA 3.5: LÓGICA DE PROBABILIDAD SEGÚN ESTADO ---
function actualizarProbabilidad(estado) {
    let nuevaProb = 10;
    switch (estado) {
        case 'nuevo': nuevaProb = 10; break;
        case 'contactado': nuevaProb = 30; break;
        case 'consulta_agendada': nuevaProb = 60; break;
        case 'contratado': nuevaProb = 100; break;
        case 'perdido': nuevaProb = 0; break;
    }
    probSlider.value = nuevaProb;
    probOutput.value = nuevaProb + '%';
}

estadoSelect.addEventListener('change', function() {
    actualizarProbabilidad(this.value);
});

// --- TAREA 4.2: CAMBIO AUTOMÁTICO AL ASIGNAR CITA ---
fechaCitaInput.addEventListener('change', function() {
    if (this.value !== "") {
        // Solo cambiamos el estado si es una etapa temprana
        if (estadoSelect.value === 'nuevo' || estadoSelect.value === 'contactado') {
            estadoSelect.value = 'consulta_agendada';
            actualizarProbabilidad('consulta_agendada');
            
            // Efecto visual para que el usuario note el cambio
            estadoSelect.style.backgroundColor = "#FFF3E0";
            setTimeout(() => { estadoSelect.style.backgroundColor = ""; }, 1500);
        }
    }
});

// VALIDACIÓN DE BOOTSTRAP
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
      form.classList.add('was-validated');
    }, false)
  })
})()
</script>

<?php include '../includes/footer.php'; ?>