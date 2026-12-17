<?php
// Health check endpoint untuk Railway & monitoring
header('Content-Type: application/json');

$status = [
    'status' => 'ok',
    'app' => 'RumahPeduli',
    'timestamp' => date('Y-m-d H:i:s'),
    'php' => PHP_VERSION,
];

// Test database connection
try {
    $host = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? 'localhost';
    $dbname = getenv('DB_DATABASE') ?: $_ENV['DB_DATABASE'] ?? '';
    $user = getenv('DB_USERNAME') ?: $_ENV['DB_USERNAME'] ?? '';
    $pass = getenv('DB_PASSWORD') ?: $_ENV['DB_PASSWORD'] ?? '';

    if ($dbname) {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass, [
            PDO::ATTR_TIMEOUT => 3,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $status['database'] = 'connected';
    } else {
        $status['database'] = 'not configured';
    }
} catch (Exception $e) {
    $status['database'] = 'error';
    http_response_code(503);
}

echo json_encode($status, JSON_PRETTY_PRINT);
