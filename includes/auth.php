<<<<<<< HEAD
<?php
// includes/auth.php
// Manejo de sesiones y protección de páginas

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica si el usuario está logueado
function usuario_logueado() {
    return isset($_SESSION['usuario_id']);
}

// Protege páginas privadas
function proteger_pagina() {
    if (!usuario_logueado()) {
        header('Location: /crm-abogados/index.php');
        exit();
    }
}

=======
<?php
// includes/auth.php
// Manejo de sesiones y protección de páginas

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica si el usuario está logueado
function usuario_logueado() {
    return isset($_SESSION['usuario_id']);
}

// Protege páginas privadas
function proteger_pagina() {
    if (!usuario_logueado()) {
        header('Location: /crm-abogados/index.php');
        exit();
    }
}

>>>>>>> 86b9197 (se crea el repositorio)
