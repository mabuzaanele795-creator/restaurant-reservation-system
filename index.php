<?php
require_once 'services/table_availability.php';
require_once 'services/reservation.php';

header('Content-Type: application/json');

// Simple router for local testing
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// GET /tables/{id}
if ($method === 'GET' && preg_match('#^/tables/(\w+)$#', $path, $matches)) {
    $tableId = $matches[1];
    echo json_encode(getTableAvailability($tableId));
    exit;
}

// PUT /tables/{id}
if ($method === 'PUT' && preg_match('#^/tables/(\w+)$#', $path, $matches)) {
    $tableId = $matches[1];
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode(updateTableAvailability($tableId, $data['available'] ?? true));
    exit;
}

// POST /reservations
// For quick browser testing, also accept GET
if (($method === 'POST' || $method === 'GET') && $path === '/reservations') {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
    echo json_encode(handleReservationRequest($data));
    exit;
}

// Default: endpoint not found
http_response_code(404);
echo json_encode(["error" => "Endpoint not found"]);
