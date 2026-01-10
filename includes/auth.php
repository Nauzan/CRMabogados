<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function usuario_logueado() {
    return isset($_SESSION['usuario_id']);
}
function proteger_pagina() {
    if (!usuario_logueado()) {
        header('Location: /crm-abogados/index.php');
        exit();
    }
}
?>
