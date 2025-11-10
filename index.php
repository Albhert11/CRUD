<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

// Ambil parameter endpoint dari URL
$endpoint = isset($_GET['endpoint']) ? $_GET['endpoint'] : '';

// Routing sederhana
switch ($endpoint) {
    case 'users':
        require_once __DIR__ . '/controllers/users.php';
        break;

    default:
        echo json_encode([
            "message" => "Endpoint not found",
            "available_endpoints" => ["users"]
        ]);
        break;
}
?>
