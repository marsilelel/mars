<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $items = $pdo->query("SELECT id,title,content,created_at,status FROM tickets ORDER BY id")->fetchAll();
    echo json_encode([
        'ok'    => true,
        'count' => count($items),
        'items' => $items,
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'error'=>'Внутренняя ошибка'], JSON_UNESCAPED_UNICODE);
}