<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}        

require_once './config/db.php';
    
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    exit('No data');
}

$pdo = getPDO();

$endpoint = $data['endpoint'];
$p256dh   = $data['keys']['p256dh'];
$auth     = $data['keys']['auth'];

$user_id = 1; // временно

$stmt = $pdo->prepare("
    INSERT INTO push_subscriptions 
    (user_id, endpoint, p256dh, auth) 
    VALUES (?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE 
    p256dh = VALUES(p256dh),
    auth = VALUES(auth)
");


$stmt->execute([$user_id, $endpoint, $p256dh, $auth]);

echo "OK";