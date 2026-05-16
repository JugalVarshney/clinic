<!-- clinic/public/index.php -->
<?php
require_once '../app/config/config.php';

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Login';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$controllerFile = APP_ROOT . '/controllers/' . $controller . 'Controller.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = $controller . 'Controller';
    $controller = new $controllerClass();
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        echo 'Action not found';
    }
} else {
    echo 'Controller not found';
}
?>