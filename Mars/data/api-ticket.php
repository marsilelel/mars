<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $rows = $pdo->query("SELECT id,title,content,created_at,status FROM tickets ORDER BY id DESC")->fetchAll();
        echo json_encode(['ok'=>true,'items'=>$rows], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Изменения — только admin + CSRF
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        http_response_code(empty($_SESSION['user']) ? 401 : 403);
        echo json_encode(['ok'=>false,'error'=>'Недостаточно прав'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $body = json_decode(file_get_contents('php://input') ?: '', true) ?: [];
    if (!checkCsrf($body['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok'=>false,'error'=>'CSRF'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'POST') {
        $title   = is_string($body['title']   ?? null) ? trim($body['title'])   : '';
        $content = is_string($body['content'] ?? null) ? trim($body['content']) : '';
        $status  = is_string($body['status']  ?? null) ? $body['status']        : '';

        $err = [];
        if (mb_strlen($title,'UTF-8')   < 3 || mb_strlen($title,'UTF-8')   > 120)  $err[] = 'title 3–120';
        if (mb_strlen($content,'UTF-8') < 20 || mb_strlen($content,'UTF-8') > 3000) $err[] = 'content 20–3000';
        if (!in_array($status, ['Новая','В работе','Решена'], true))                $err[] = 'status';
        if ($err) {
            http_response_code(422);
            echo json_encode(['ok'=>false,'error'=>implode('; ', $err)], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $st = $pdo->prepare("INSERT INTO tickets (title,content,status) VALUES (:t,:c,:s)");
        $st->execute([':t'=>$title, ':c'=>$content, ':s'=>$status]);
        echo json_encode(['ok'=>true, 'id'=>(int)$pdo->lastInsertId()], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'DELETE') {
        $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'id']); exit; }
        $st = $pdo->prepare("DELETE FROM tickets WHERE id = :id");
        $st->execute([':id'=>$id]);
        echo json_encode(['ok'=>true, 'deleted'=>(bool)$st->rowCount()], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(405);
    echo json_encode(['ok'=>false,'error'=>'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'error'=>'Внутренняя ошибка'], JSON_UNESCAPED_UNICODE);
}