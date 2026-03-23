<?php
/**
 * MicroLend SaaS - Unified API Router
 * Dispatches all /api requests to Controllers.
 */

namespace App;

use App\Controllers\ApiController;

// Autoloading (PSR-4 Simulation)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

// Set Security & JSON Headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// 1. Detect Request Method & Endpoint
$method = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($requestUri, '/'));

// Check if it's an API request (e.g., /api/tenant/5)
if ($pathParts[0] !== 'api') {
    http_response_code(404);
    echo json_encode(['error' => 'Invalid API Endpoint']);
    exit;
}

$resource = $pathParts[1] ?? '';
$resourceId = $pathParts[2] ?? null;

// Instantiate API Controller
$api = new ApiController();

// 2. Routing Logic
try {
    switch ($resource) {
        case 'tenant':
            if ($method === 'GET' && $resourceId) {
                echo $api->getTenant((int)$resourceId);
            }
            break;

        case 'pages':
            if ($method === 'GET' && $resourceId) {
                echo $api->getPages((int)$resourceId);
            }
            break;

        case 'calculate':
            if ($method === 'GET') {
                $amount = $_GET['amount'] ?? 0;
                $rate = $_GET['rate'] ?? 0.02;
                $months = $_GET['months'] ?? 12;
                echo $api->calculateRepayment((float)$amount, (float)$rate, (int)$months);
            }
            break;

        case 'applications':
            if ($method === 'POST') {
                $json = file_get_contents('php://input');
                $data = json_decode($json, true);
                echo $api->submitApplication($data);
            }
            break;

        case 'migrate':
            if ($method === 'POST') {
                $json = file_get_contents('php://input');
                $data = json_decode($json, true);
                echo $api->ingestLegacySite($data['tenant_id'], $data['html']);
            }
            break;

        case 'preview':
             if ($method === 'GET' && $resourceId) {
                 echo $api->getPreview((int)$resourceId);
             }
             break;

        default:
            throw new \Exception("Resource not found: /api/{$resource}");
    }
} catch (\Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage(), 'status' => 'fail']);
}
