<<<<<<< HEAD
<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            header('Location: pages/dashboard.php');
            exit;
        } else {
            $error = "Correo o contraseña incorrectos";
        }
    } else {
        $error = "Todos los campos son obligatorios";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Legal CRM</title>
    <link href="assets/css/tabler.min.css" rel="stylesheet"/>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        /* FONDO CON LA RUTA QUE CONFIRMASTE */
        .bg-full {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url('assets/img/fondo login.png') no-repeat center center;
            background-size: cover;
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* TARJETA DE LOGIN CORREGIDA */
        .login-card {
            width: 100%;
            max-width: 380px; /* Tamaño ideal para no distorsionar */
            background: rgba(245, 241, 237, 0.98); /* Crema Pergamino */
            padding: 35px;
            border-radius: 12px;
            border: 2px solid #8B5A2B; /* Nogal */
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            z-index: 10;
        }

        .login-title {
            color: #4E2319; /* Caoba */
            font-family: 'Georgia', serif;
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 0;
            text-align: center;
        }

        .login-subtitle {
            color: #8B5A2B;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
        }

        /* CORRECCIÓN DE CAMPOS DISTORSIONADOS */
        .form-group {
            margin-bottom: 15px;
            text-align: left; /* Alinea los labels a la izquierda */
        }

        .form-label {
            display: block;
            font-weight: bold;
            color: #4E2319;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100% !important; /* Fuerza el ancho completo */
            padding: 10px 15px;
            border: 1px solid #C19A6B;
            border-radius: 6px;
            background-color: #fff;
        }

        .btn-madera {
            background-color: #8B5A2B !important;
            border: none;
            color: white !important;
            font-weight: bold;
            padding: 12px;
            width: 100%;
            margin-top: 10px;
            text-transform: uppercase;
            transition: 0.3s ease;
            cursor: pointer;
        }

        .btn-madera:hover {
            background-color: #4E2319 !important;
            transform: translateY(-2px);
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="bg-full">
        <div class="login-card">
            <h1 class="login-title">LEGAL CRM</h1>
            <p class="login-subtitle">Acceso al Despacho</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" name="email" placeholder="usuario@despacho.com" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-madera">
                    Entrar al Sistema
                </button>
            </form>

            <div style="margin-top: 25px; border-top: 1px solid #C19A6B; padding-top: 15px; text-align: center;">
                <small style="color: #8B5A2B; font-style: italic;">&copy; 2026 Prestigio y Excelencia Jurídica</small>
            </div>
        </div>
    </div>

</body>
</html>

=======
<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Procesar login
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {

        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            // Crear sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            header('Location: pages/dashboard.php');
            exit;
        } else {
            $error = "Correo o contraseña incorrectos";
        }

    } else {
        $error = "Todos los campos son obligatorios";
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card">
            <div class="card-body">

                <h2 class="card-title text-center mb-4">Iniciar Sesión</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Entrar
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

>>>>>>> 86b9197 (se crea el repositorio)
