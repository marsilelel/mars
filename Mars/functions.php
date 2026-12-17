<?php
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function csrf(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}

function checkCsrf($t): bool {
    return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}

function requireAdmin(): void {
    if (empty($_SESSION['user'])) { http_response_code(401); exit('Требуется вход'); }
    if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); exit('Доступ только для администратора'); }
}

function requireUser(): void {
    if (empty($_SESSION['user'])) { http_response_code(401); exit('Требуется вход'); }
}

function avgTitleLen(array $items): float {
    if (!$items) return 0.0;
    $sum = 0;
    foreach ($items as $it) $sum += mb_strlen((string)$it['title'], 'UTF-8');
    return round($sum / count($items), 1);
}

/** ОСОБЕННОСТЬ ВАРИАНТА 17: доля решённых заявок, % с одним знаком; null при 0 записей */
function solvedPercent(array $items): ?float {
    $total = count($items);
    if ($total === 0) return null;
    $solved = 0;
    foreach ($items as $it) {
        if ($it['status'] === 'Решена') $solved++;
    }
    return round($solved / $total * 100, 1);
}

function flash(string $msg): void   { $_SESSION['flash'] = $msg; }
function takeFlash(): ?string {
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}