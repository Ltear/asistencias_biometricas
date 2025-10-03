<?php
/**
 * Sistema de Control de Asistencias Biométricas
 * Punto de entrada principal - Estructura MVC
 */

// Configuración de errores para desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definir constantes del sistema
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('CONFIG_PATH', BASE_PATH . '/config');

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        APP_PATH . '/models/',
        APP_PATH . '/controllers/',
        APP_PATH . '/core/',
        CONFIG_PATH . '/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Iniciar sesión
session_start();

// Incluir configuración
require_once CONFIG_PATH . '/database.php';

// Enrutador simple
$controller = $_GET['controller'] ?? 'Home';
$action = $_GET['action'] ?? 'index';

// Sanitizar nombres
$controller = ucfirst(strtolower($controller));
$action = strtolower($action);

// Crear instancia del controlador
$controllerClass = $controller . 'Controller';

if (class_exists($controllerClass)) {
    $controllerInstance = new $controllerClass();
    
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        // Acción no encontrada
        header("HTTP/1.0 404 Not Found");
        echo "Acción no encontrada: $action";
    }
} else {
    // Controlador no encontrado
    header("HTTP/1.0 404 Not Found");
    echo "Controlador no encontrado: $controller";
}
?>