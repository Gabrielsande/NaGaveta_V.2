<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$jogadorId = filter_var($d['jogador_id'] ?? null, FILTER_VALIDATE_INT);
if (!$equipeId || $equipeId <= 0 || !$jogadorId || $jogadorId <= 0) erro('Dados inválidos.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/elenco.php';
try {
    $pdo->beginTransaction();
    if (!contextoEquipe($pdo, $equipeId, $usuarioId)) { $pdo->rollBack(); erro('Carreira não encontrada.', 404); }
    $s = $pdo->prepare('SELECT id, elenco_id FROM emprestimos WHERE equipe_id = ? AND jogador_id = ? FOR UPDATE');
    $s->execute([$equipeId, $jogadorId]);
    $em = $s->fetch();
    if (!$em) { $pdo->rollBack(); erro('Empréstimo não encontrado.', 404); }
    $pdo->prepare('UPDATE elenco SET ativo = 1 WHERE id = ?')->execute([$em['elenco_id']]);
    $pdo->prepare('DELETE FROM emprestimos WHERE id = ?')->execute([$em['id']]);
    $pdo->commit();
    responder(['sucesso' => true, 'mensagem' => 'Jogador de volta ao elenco.']);
} catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
