<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responder(int $codigo, array $dados): never
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!usuario_logado()) {
    responder(401, ['erro' => 'login']);
}
$csrf = $_SESSION['csrf'];
session_write_close();   // não trava as outras consultas da mesma sessão
$pdo = db();

/** Aceita apenas os campos conhecidos, no formato certo. */
function limpar(array $in): array
{
    $out = [];
    foreach ($in as $k => $v) {
        $ok = match ($k) {
            'title' => is_string($v) && trim($v) !== '' && mb_strlen($v) <= 80,
            'date' => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v),
            'time' => is_string($v) && preg_match('/^\d{2}:\d{2}$/', $v),
            'category' => in_array($v, ['Edição', 'Entrega', 'Captação', 'Reunião', 'Pessoal', 'Lembrete'], true),
            'reminder' => in_array($v, [0, 10, 30, 60, 1440], true),
            'note' => is_string($v) && mb_strlen($v) <= 240,
            'done' => is_bool($v),
            'doneAt' => $v === null || (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)),
            'steps' => is_array($v) && count($v) <= 10 && array_filter($v, 'is_string') === $v,
            default => false,
        };
        if ($ok) {
            $out[$k] = $v;
        }
    }
    return $out;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string) ($_SERVER['HTTP_X_CSRF'] ?? ''))) {
        responder(403, ['erro' => 'csrf']);
    }
    $corpo = json_decode((string) file_get_contents('php://input'), true);
    $ops = is_array($corpo['ops'] ?? null) ? $corpo['ops'] : [];

    $pdo->beginTransaction();
    $ler = $pdo->prepare('SELECT dados FROM eventos WHERE id = ? FOR UPDATE');
    $gravar = $pdo->prepare('INSERT INTO eventos (id, dados) VALUES (?, ?) ON DUPLICATE KEY UPDATE dados = VALUES(dados)');
    $apagar = $pdo->prepare('DELETE FROM eventos WHERE id = ?');
    foreach ($ops as $op) {
        $id = $op['id'] ?? null;
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9_]{5,40}$/', $id)) {
            continue;
        }
        if (($op['op'] ?? '') === 'delete') {
            $apagar->execute([$id]);
            continue;
        }
        $ler->execute([$id]);
        $atual = $ler->fetchColumn();
        $campos = limpar(is_array($op['data'] ?? null) ? $op['data'] : []);
        // Alteração em evento que outra pessoa excluiu não o traz de volta.
        if ($atual === false && (($op['op'] ?? '') !== 'new' || !isset($campos['title'], $campos['date'], $campos['time']))) {
            continue;
        }
        // Só os campos alterados são gravados por cima.
        $novo = array_merge($atual === false ? [] : json_decode($atual, true), $campos);
        $gravar->execute([$id, json_encode($novo, JSON_UNESCAPED_UNICODE)]);
    }
    $pdo->commit();
}

$eventos = [];
foreach ($pdo->query('SELECT id, dados FROM eventos ORDER BY id') as $linha) {
    $eventos[] = ['id' => $linha['id']] + json_decode($linha['dados'], true);
}
responder(200, ['events' => $eventos]);
