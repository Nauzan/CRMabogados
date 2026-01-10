<?php
require_once '../includes/auth.php';
proteger_pagina();
require_once '../includes/db.php';

include '../includes/header.php';
?>
<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header mt-3">
            <h2 class="page-title">Agenda Jurídica</h2>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <p>Aquí se integrará el calendario de citas para los clientes con estado "Consulta Agendada".</p>
                </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>