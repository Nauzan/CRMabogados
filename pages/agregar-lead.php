<?php
session_start();

// 1. SEGURIDAD: Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

$mensaje = "";
$tipo_mensaje = "";

// 2. LÓGICA DE PROCESAMIENTO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $tipo_caso = $_POST['tipo_caso'];
    $fuente = $_POST['fuente'];
    $urgencia = $_POST['urgencia'];
    $estado = $_POST['estado'];
    $valor_estimado = !empty($_POST['valor_estimado']) ? $_POST['valor_estimado'] : 0;
    $descripcion = trim($_POST['descripcion']);
    $usuario_id = $_SESSION['usuario_id'];

    if (empty($nombre) || empty($email)) {
        $mensaje = "❌ Por favor, completa los campos obligatorios (Nombre y Email).";
        $tipo_mensaje = "danger";
    } else {
        try {
            // A. VALIDACIÓN DE EMAIL ÚNICO (Criterio de Aceptación)
            $stmt_check = $pdo->prepare("SELECT id FROM leads WHERE email = ?");
            $stmt_check->execute([$email]);
            
            if ($stmt_check->fetch()) {
                $mensaje = "⚠️ El correo <b>$email</b> ya está registrado en otro expediente.";
                $tipo_mensaje = "warning";
            } else {
                // B. PROBABILIDAD AUTOMÁTICA SEGÚN ESTADO
                $probabilidades = [
                    'nuevo' => 10,
                    'contactado' => 25,
                    'consulta_agendada' => 50,
                    'contratado' => 100
                ];
                $probabilidad = $probabilidades[$estado] ?? 10;

                // C. INSERCIÓN DE DATOS
                $sql = "INSERT INTO leads (usuario_id, nombre_completo, email, telefono, tipo_caso, estado, fuente, urgencia, valor_estimado, probabilidad, descripcion, fecha_contacto) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $usuario_id, $nombre, $email, $telefono, $tipo_caso, 
                    $estado, $fuente, $urgencia, $valor_estimado, $probabilidad, $descripcion
                ]);

                // Redirigir con éxito para evitar reenvío de formulario
                header("Location: leads.php?status=success");
                exit();
            }

        } catch (PDOException $e) {
            $mensaje = "❌ Error al guardar: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header d-print-none mt-3">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title" style="color: #3E2723; font-weight: bold;">Apertura de Nuevo Expediente</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible" role="alert">
                <div><?php echo $mensaje; ?></div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-12">
                <form action="" method="POST" class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h3 class="card-title text-primary">Información del Cliente y Caso</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required fw-bold">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" placeholder="Nombre del titular" value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required fw-bold">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" placeholder="email@cliente.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Teléfono WhatsApp</label>
                                <input type="text" name="telefono" class="form-control" placeholder="Ej. +5212345678" value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Rama Jurídica</label>
                                <select name="tipo_caso" class="form-select">
                                    <option value="civil">⚖️ Civil</option>
                                    <option value="penal">🛡️ Penal</option>
                                    <option value="familiar">👨‍👩‍👧 Familiar</option>
                                    <option value="laboral">💼 Laboral</option>
                                    <option value="mercantil">🏢 Mercantil</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Estado Inicial</label>
                                <select name="estado" class="form-select bg-blue-lt">
                                    <option value="nuevo">Nuevo Prospecto (10%)</option>
                                    <option value="contactado">En Contacto (25%)</option>
                                    <option value="consulta_agendada">Cita Programada (50%)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Urgencia</label>
                                <select name="urgencia" class="form-select">
                                    <option value="Baja">🟢 Baja</option>
                                    <option value="Media" selected>🟡 Media</option>
                                    <option value="Alta">🔴 Alta</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Honorarios Estimados ($)</label>
                                <input type="number" name="valor_estimado" class="form-control" placeholder="0.00" step="0.01">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fuente de Origen</label>
                                <select name="fuente" class="form-select">
                                    <option value="web">Sitio Web</option>
                                    <option value="redes_sociales">Redes Sociales</option>
                                    <option value="referido">Referido</option>
                                    <option value="llamada_directa">Llamada Directa</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Descripción del Asunto</label>
                                <textarea name="descripcion" class="form-control" rows="3" placeholder="Resumen del problema legal..."><?php echo isset($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-end">
                        <div class="d-flex">
                            <a href="leads.php" class="btn btn-link link-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary ms-auto px-4">Registrar y Asignar Probabilidad</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>