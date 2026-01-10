<<<<<<< HEAD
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

// 2. LÓGICA DE PROCESAMIENTO DEL FORMULARIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y limpiar datos básicos
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $tipo_caso = $_POST['tipo_caso'];
    $fuente = $_POST['fuente'];
    $descripcion = trim($_POST['descripcion']);
    $usuario_id = $_SESSION['usuario_id']; // Asociar el lead al abogado que lo registra

    // Validación simple: Nombre y Email son obligatorios
    if (empty($nombre) || empty($email)) {
        $mensaje = "❌ Por favor, completa los campos obligatorios (Nombre y Email).";
        $tipo_mensaje = "danger";
    } else {
        try {
            // Preparar la consulta SQL de inserción
            $sql = "INSERT INTO leads (usuario_id, nombre_completo, email, telefono, tipo_caso, estado, fuente, descripcion, fecha_contacto) 
                    VALUES (?, ?, ?, ?, ?, 'nuevo', ?, ?, CURDATE())";
            
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar con los datos del formulario de forma segura
            $stmt->execute([
                $usuario_id,
                $nombre,
                $email,
                $telefono,
                $tipo_caso,
                $fuente,
                $descripcion
            ]);

            $mensaje = "✅ ¡Lead registrado con éxito!";
            $tipo_mensaje = "success";
            
            // Opcional: Limpiar campos después de éxito
            $nombre = $email = $telefono = $descripcion = "";

        } catch (PDOException $e) {
            $mensaje = "❌ Error al guardar: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Registrar Nuevo Cliente</h2>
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
                <form action="" method="POST" class="card">
                    <div class="card-header">
                        <h3 class="card-title">Información del Contacto</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" placeholder="Ej. Juan Pérez" value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" placeholder="juan@ejemplo.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" placeholder="555-0102" value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo de Caso</label>
                                <select name="tipo_caso" class="form-select">
                                    <option value="civil">Civil</option>
                                    <option value="penal">Penal</option>
                                    <option value="familiar">Familiar</option>
                                    <option value="laboral">Laboral</option>
                                    <option value="mercantil">Mercantil</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fuente de Origen</label>
                                <select name="fuente" class="form-select">
                                    <option value="web">Sitio Web</option>
                                    <option value="redes_sociales">Redes Sociales</option>
                                    <option value="referido">Referido</option>
                                    <option value="llamada_directa">Llamada Directa</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descripción o Notas Iniciales</label>
                                <textarea name="descripcion" class="form-control" rows="4" placeholder="Detalles sobre el caso..."><?php echo isset($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="d-flex">
                            <a href="leads.php" class="btn btn-link">Cancelar</a>
                            <button type="submit" class="btn btn-primary ms-auto">Guardar Lead</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

=======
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

// 2. LÓGICA DE PROCESAMIENTO DEL FORMULARIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y limpiar datos básicos
    $nombre = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $tipo_caso = $_POST['tipo_caso'];
    $fuente = $_POST['fuente'];
    $descripcion = trim($_POST['descripcion']);
    $usuario_id = $_SESSION['usuario_id']; // Asociar el lead al abogado que lo registra

    // Validación simple: Nombre y Email son obligatorios
    if (empty($nombre) || empty($email)) {
        $mensaje = "❌ Por favor, completa los campos obligatorios (Nombre y Email).";
        $tipo_mensaje = "danger";
    } else {
        try {
            // Preparar la consulta SQL de inserción
            $sql = "INSERT INTO leads (usuario_id, nombre_completo, email, telefono, tipo_caso, estado, fuente, descripcion, fecha_contacto) 
                    VALUES (?, ?, ?, ?, ?, 'nuevo', ?, ?, CURDATE())";
            
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar con los datos del formulario de forma segura
            $stmt->execute([
                $usuario_id,
                $nombre,
                $email,
                $telefono,
                $tipo_caso,
                $fuente,
                $descripcion
            ]);

            $mensaje = "✅ ¡Lead registrado con éxito!";
            $tipo_mensaje = "success";
            
            // Opcional: Limpiar campos después de éxito
            $nombre = $email = $telefono = $descripcion = "";

        } catch (PDOException $e) {
            $mensaje = "❌ Error al guardar: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Registrar Nuevo Cliente</h2>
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
                <form action="" method="POST" class="card">
                    <div class="card-header">
                        <h3 class="card-title">Información del Contacto</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" placeholder="Ej. Juan Pérez" value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" placeholder="juan@ejemplo.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" placeholder="555-0102" value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo de Caso</label>
                                <select name="tipo_caso" class="form-select">
                                    <option value="civil">Civil</option>
                                    <option value="penal">Penal</option>
                                    <option value="familiar">Familiar</option>
                                    <option value="laboral">Laboral</option>
                                    <option value="mercantil">Mercantil</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fuente de Origen</label>
                                <select name="fuente" class="form-select">
                                    <option value="web">Sitio Web</option>
                                    <option value="redes_sociales">Redes Sociales</option>
                                    <option value="referido">Referido</option>
                                    <option value="llamada_directa">Llamada Directa</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descripción o Notas Iniciales</label>
                                <textarea name="descripcion" class="form-control" rows="4" placeholder="Detalles sobre el caso..."><?php echo isset($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="d-flex">
                            <a href="leads.php" class="btn btn-link">Cancelar</a>
                            <button type="submit" class="btn btn-primary ms-auto">Guardar Lead</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

>>>>>>> 86b9197 (se crea el repositorio)
<?php include '../includes/footer.php'; ?>