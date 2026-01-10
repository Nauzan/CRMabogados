<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Abogados - Prestigio Jurídico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/css/tabler.min.css">
    <style>
        :root { 
            --caoba: #3E2723; /* Color madera oscuro de la barra */
            --nogal: #8B5A2B; /* Color del borde de acento */
            --roble: #A1887F; 
        }
        
        .navbar { 
            background-color: var(--caoba) !important; 
            border-bottom: 2px solid var(--nogal); 
            height: 70px; 
        }
        
        .nav-link, .navbar-brand { color: white !important; }

        /* Estilo para el Logo del Mazo de la Justicia */
        .brand-logo {
            height: 60px; /* Tamaño ajustado para resaltar el mazo */
            width: auto;
            margin-right: 12px;
            filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.2)); /* Le da profundidad al mazo */
        }

        /* Botón de Administrador interactivo */
        .user-btn {
            background: none;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 5px 12px;
            border-radius: 4px;
        }
        .user-btn:hover { background: rgba(255,255,255,0.1); }

        /* Menú personalizado que aparece al hacer clic */
        .custom-menu {
            display: none; 
            position: absolute;
            top: 65px;
            right: 0;
            background: white;
            border: 1px solid var(--roble);
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 3000;
            min-width: 160px;
        }

        .custom-menu a {
            display: block;
            padding: 12px 16px;
            color: var(--caoba);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .custom-menu a:hover { 
            background: #f8f9fa; 
            color: var(--nogal); 
        }

        .show-menu { display: block !important; }
    </style>
</head>
<body>
<header class="navbar navbar-expand-md navbar-dark d-print-none">
    <div class="container-xl">
        <h1 class="navbar-brand pe-md-3">
            <a href="dashboard.php" style="display: flex; align-items: center; text-decoration: none; color: white;">
            <img src="/crm-abogados/assets/logo.png" alt="CRM Legal" class="brand-logo">
                <span class="d-none d-sm-inline">CRM Abogados</span>
            </a>
        </h1>

        <div class="collapse navbar-collapse" id="navbar-menu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="leads.php">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="kanban.php">Pipeline Kanban</a></li>
                <li class="nav-item"><a class="nav-link" href="calendario.php">Agenda</a></li>
            </ul>
        </div>

        <div class="navbar-nav flex-row order-md-last align-items-center position-relative">
            <button class="user-btn" onclick="toggleUserMenu(event)">
                <span class="avatar avatar-sm bg-light me-2">👤</span>
                <span class="fw-bold d-none d-md-block"><?php echo $_SESSION['usuario_nombre'] ?? 'Administrador'; ?></span>
                <span class="ms-2" style="font-size: 0.7rem;">▼</span>
            </button>

            <div id="myUserMenu" class="custom-menu">
                <a href="perfil.php">👤 Mi Perfil</a>
                <div style="border-top: 1px solid #eee; margin: 0;"></div>
                <a href="logout.php" style="color: #555;">🚪 Cerrar Sesión</a>
            </div>
        </div>
    </div>
</header>

<script>
// Lógica para abrir y cerrar el menú del Administrador
function toggleUserMenu(event) {
    event.stopPropagation();
    const menu = document.getElementById("myUserMenu");
    menu.classList.toggle("show-menu");
}

// Cierra el menú automáticamente si se hace clic fuera del botón
window.onclick = function(event) {
    const menu = document.getElementById("myUserMenu");
    if (menu && menu.classList.contains('show-menu')) {
        if (!event.target.closest('.user-btn')) {
            menu.classList.remove('show-menu');
        }
    }
}
</script>