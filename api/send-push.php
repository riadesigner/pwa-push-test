<?php

require_once './config/db.php';
require_once './vendor/autoload.php';
$VAPID = require_once './config/push.php';

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

$auth = [
    'VAPID' => [
        'subject' => 'mailto:admin@cafe.ru',
        'publicKey' => $VAPID['publicKey'],
        'privateKey' => $VAPID['privateKey'],
    ],
];

// получаем user_id для теста
$user_id = $_GET['user_id'] ?? 1;

$pdo = getPDO();

// получаем подписки пользователя
$stmt = $pdo->prepare("SELECT * FROM push_subscriptions WHERE user_id = ?");
$stmt->execute([$user_id]);
$subscriptions = $stmt->fetchAll();

if (!$subscriptions) {
    die("Нет подписок");
}

$webPush = new WebPush($auth);


foreach ($subscriptions as $sub) {

    $subscription = Subscription::create([
        'endpoint' => $sub['endpoint'],
        'publicKey' => $sub['p256dh'],
        'authToken' => $sub['auth'],
    ]);

    $payload = json_encode([
        'title' => 'Новый заказ',
        'body'  => 'Столик №5',
        'url'   => 'http://localhost/order?id=5'
    ]);

    $webPush->queueNotification($subscription, $payload);
}

// отправляем
foreach ($webPush->flush() as $report) {
    $endpoint = $report->getRequest()->getUri()->__toString();
    if ($report->isSuccess()) {
        echo "Отправлено успешно: {$endpoint}<br><hr>";
    } else {
        
        $status = $report->getResponse() ? $report->getResponse()->getStatusCode() : '0';
        echo "Ошибка: {$endpoint} статус {$status}<br>";
        echo "Подробности: {$report->getReason()}<br>";
        if ($status == 404 || $status == 410) {
            // удалить dead subscription
            $stmt = $pdo->prepare("DELETE FROM push_subscriptions WHERE endpoint = ?");
            $stmt->execute([$endpoint]);
        }
    }
}