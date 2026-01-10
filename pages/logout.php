<<<<<<< HEAD
<?php
session_start();
session_unset();
session_destroy();
// Sale de la carpeta /pages/ para buscar el login en la raíz del proyecto
header("Location: ../index.php"); 
exit();
?>
=======
<?php
session_start();
session_destroy(); // Destruye toda la información de la sesión
header("Location: ../index.php"); // Redirige al login
exit();
?>
>>>>>>> 86b9197 (se crea el repositorio)
