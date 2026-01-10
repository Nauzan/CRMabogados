<?php
// 1. SEGURIDAD: Iniciar sesión y verificar acceso
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

// 2. CONEXIÓN: Llamar a la base de datos
require_once '../includes/db.php';

$usuario_id = $_SESSION['usuario_id'];
$mensaje = "";
$tipo_alerta = "success";

// 3. LÓGICA DE ACTUALIZACIÓN (Cuando el usuario envía el formulario)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $nueva_pass = trim($_POST['password']);
    
    if (!empty($nueva_pass)) {
        try {
            // Encriptar la nueva contraseña
            $pass_hash = password_hash($nueva_pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->execute([$pass_hash, $usuario_id]);
            $mensaje = "✅ Contraseña actualizada correctamente.";
        } catch (PDOException $e) {
            $mensaje = "❌ Error al actualizar: " . $e->getMessage();
            $tipo_alerta = "danger";
        }
    } else {
        $mensaje = "⚠️ La contraseña no puede estar vacía.";
        $tipo_alerta = "warning";
    }
}

// 4. CONSULTA DE DATOS (Corregida: usamos 'nombre' en lugar de 'usuario')
try {
    $stmt_user = $pdo->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
    $stmt_user->execute([$usuario_id]);
    $datos_user = $stmt_user->fetch();
} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}

// 5. INCLUIR HEADER
include '../includes/header.php';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Configuración de Perfil</h2>
                <div class="text-muted mt-1">Gestiona tu información personal y seguridad</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><?php echo $mensaje; ?></div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Mis Datos</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($datos_user['nombre'] ?? 'Administrador'); ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($datos_user['email'] ?? ''); ?>" disabled>
                        </div>
                        
                        <hr>
                        
                        <form action="perfil.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-danger">Cambiar Contraseña</label>
                                <input type="password" name="password" class="form-control" placeholder="Escribe tu nueva contraseña" required>
                                <small class="form-hint">Mínimo 6 caracteres recomendados.</small>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-4 0l0 -4" /></svg>
                                    Actualizar Seguridad
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="dashboard.php" class="link-secondary">Volver al Dashboard</a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
// 6. INCLUIR FOOTER
include '../includes/footer.php'; 
?>