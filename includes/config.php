<?php
/**
 * Configuración Global del Sistema CRM
 * Este archivo centraliza las credenciales de base de datos y ajustes del servidor.
 * * @author Nauzan
 * @version 1.2 - Sprint 2
 * @project CRM Abogados Legal
 */

// 1. Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'crm_abogados');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 2. Configuración general del aplicativo
define('APP_NAME', 'CRM Abogados');
define('APP_URL', 'http://localhost/crm-abogados');

// 3. Ajustes de servidor y localización
date_default_timezone_set('America/Bogota');

// 4. Reporte de errores (Habilitado para etapa de desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>
