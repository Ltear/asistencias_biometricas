<?php
/**
 * Controlador Base
 */

class Controller {
    protected function loadView($view, $data = []) {
        // Extraer datos para la vista
        extract($data);
        
        // Cargar la vista
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vista no encontrada: $view");
        }
    }
    
    protected function loadModel($model) {
        $modelFile = APP_PATH . '/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Modelo no encontrado: $model");
        }
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit();
    }
    
    protected function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
?>