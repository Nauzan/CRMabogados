<?php
session_start();
session_unset();
session_destroy();
// Sale de la carpeta /pages/ para buscar el login en la raíz del proyecto
header("Location: ../index.php"); 
exit();
?>
