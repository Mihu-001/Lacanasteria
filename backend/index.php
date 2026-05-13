<?php

// CORS Headers - Allow requests from frontend
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'utils/Response.php';

// Parse the URL
// Example: /api/productos -> we extract "productos"
// Note: Depending on Apache configuration, REQUEST_URI might contain the subfolder path.
$request_uri = $_SERVER['REQUEST_URI'];

// Clean up base path if running in a subdirectory (e.g. /Lacanasteria/backend/)
$script_name = $_SERVER['SCRIPT_NAME'];
$base_dir = dirname($script_name);
if (strpos($request_uri, $base_dir) === 0) {
    $request_uri = substr($request_uri, strlen($base_dir));
}

// Extract path without query parameters
$path = parse_url($request_uri, PHP_URL_PATH);
$path = trim($path, '/');
$parts = explode('/', $path);

// The API endpoints should start with 'api'
if ($parts[0] !== 'api') {
    Response::json('error', 'Endpoint no encontrado', null, 404);
}

// Controller logic routing
$resource = isset($parts[1]) ? $parts[1] : '';
$id = isset($parts[2]) ? $parts[2] : null;
$method = $_SERVER['REQUEST_METHOD'];

// Load Database Config
require_once 'config/database.php';

// Very basic router
switch ($resource) {
    case 'productos':
        require_once 'controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->handleRequest($method, $id);
        break;
        
    case 'auth':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $action = $id; // For auth, the 3rd part is the action (login, register)
        $controller->handleRequest($method, $action);
        break;
        
    case 'categorias':
        require_once 'controllers/CategoriaController.php';
        $controller = new CategoriaController();
        $controller->handleRequest($method, $id);
        break;
        
    case 'proveedores':
        require_once 'controllers/ProveedorController.php';
        $controller = new ProveedorController();
        $controller->handleRequest($method, $id);
        break;

    case 'zonas-envio':
        require_once 'controllers/ZonaEnvioController.php';
        $controller = new ZonaEnvioController();
        $controller->handleRequest($method, $id);
        break;

    case 'pedidos':
        require_once 'controllers/PedidoController.php';
        $controller = new PedidoController();
        $action_or_id = $id; // could be id, 'usuario', etc.
        $controller->handleRequest($method, $action_or_id, isset($parts[3]) ? $parts[3] : null);
        break;

    default:
        Response::json('error', 'Recurso no encontrado: ' . $resource, null, 404);
        break;
}
