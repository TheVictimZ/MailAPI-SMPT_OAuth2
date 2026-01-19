<?php
/**
 * Application Entry Point
 */

// Load configuration
require_once dirname(__DIR__) . '/app/config/config.php';

// Autoload classes
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load helper functions
require_once APP_PATH . '/helpers/functions.php';

// Load routes
$routes = require APP_PATH . '/config/routes.php';

// Get current request
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path from URI
$basePath = parse_url(APP_URL, PHP_URL_PATH);
$requestUri = str_replace($basePath, '', $requestUri);
$requestUri = '/' . trim($requestUri, '/');

// Check if API request
$isApiRequest = strpos($requestUri, '/api/') === 0;

// Route matching function
function matchRoute(string $pattern, string $uri): ?array
{
    // Convert route pattern to regex
    $pattern = preg_replace('/\{([a-z]+)\}/', '(?P<$1>[^/]+)', $pattern);
    $pattern = '#^' . $pattern . '$#';
    
    if (preg_match($pattern, $uri, $matches)) {
        // Filter out numeric keys
        return array_filter($matches, fn($k) => !is_numeric($k), ARRAY_FILTER_USE_KEY);
    }
    
    return null;
}

// Find matching route
$controller = null;
$method = null;
$params = [];

// Check API routes first
if ($isApiRequest && isset($routes['API'][$requestMethod])) {
    foreach ($routes['API'][$requestMethod] as $pattern => $handler) {
        $params = matchRoute($pattern, $requestUri);
        if ($params !== null) {
            $controller = $handler[0];
            $method = $handler[1];
            
            // API authentication
            require_once APP_PATH . '/middleware/ApiAuthMiddleware.php';
            $apiAuth = new \App\Middleware\ApiAuthMiddleware();
            $apiAuth->handle();
            
            break;
        }
    }
}

// Check regular routes
if ($controller === null && isset($routes[$requestMethod])) {
    foreach ($routes[$requestMethod] as $pattern => $handler) {
        $params = matchRoute($pattern, $requestUri);
        if ($params !== null) {
            $controller = $handler[0];
            $method = $handler[1];
            break;
        }
    }
}

// Execute controller
if ($controller && $method) {
    $controllerClass = "App\\Controllers\\{$controller}";
    $controllerFile = APP_PATH . "/controllers/{$controller}.php";
    
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        
        if (class_exists($controllerClass)) {
            $instance = new $controllerClass();
            
            if (method_exists($instance, $method)) {
                call_user_func_array([$instance, $method], array_values($params));
                exit;
            }
        }
    }
}

// 404 Not Found
http_response_code(404);
if ($isApiRequest || is_ajax()) {
    json_response(['error' => 'Not Found'], 404);
} else {
    view('errors/404');
}
