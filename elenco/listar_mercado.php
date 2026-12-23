<?php
// Coloca o jogador na lista de venda / empréstimo (ou tira da lista, com tipo vazio).
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$jogadorId = filter_var($d['jogador_id'] ?? null, FILTER_VALIDATE_INT);
$tipo = $d['tipo'] ?? null;
if (!$equipeId || $equipeId <= 0 || !$jogadorId || $jogadorId <= 0) erro('Dados inválidos.');
if ($tipo !== null && $tipo !== '' && !in_array($tipo, ['VENDA', 'EMPRESTIMO'], true)) erro('Tipo inválido.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/elenco.php';
try {
    $pdo->beginTransaction();
    if (!contextoEquipe($pdo, $equipeId, $usuarioId)) { $pdo->rollBack(); erro('Carreira não encontrada.', 404); }
    $s = $pdo->prepare("SELECT j.nome FROM elenco e INNER JOIN jogadores j ON j.id = e.jogador_id WHERE e.equipe_id = ? AND e.jogador_id = ? AND e.ativo = 1");
    $s->execute([$equipeId, $jogadorId]);
    $nome = $s->fetchColumn();
    if (!$nome) { $pdo->rollBack(); erro('Jogador não encontrado no elenco.', 404); }
    $s = $pdo->prepare('SELECT id FROM listagens WHERE equipe_id = ? AND jogador_id = ? FOR UPDATE');
    $s->execute([$equipeId, $jogadorId]);
    $lid = $s->fetchColumn();
    if ($lid) {
        $pdo->prepare('DELETE FROM propostas WHERE listagem_id = ?')->execute([$lid]);
        $pdo->prepare('DELETE FROM listagens WHERE id = ?')->execute([$lid]);
    }
    if (!$tipo) { $pdo->commit(); responder(['sucesso' => true, 'mensagem' => "$nome saiu da lista do mercado."]); }
    $pdo->prepare('INSERT INTO listagens (equipe_id, jogador_id, tipo) VALUES (?, ?, ?)')->execute([$equipeId, $jogadorId, $tipo]);
    $lid = (int) $pdo->lastInsertId();
    if (mt_rand(1, 100) <= 60) gerarProposta($pdo, $lid, $equipeId, $jogadorId, $tipo);
    $pdo->commit();
    responder(['sucesso' => true, 'mensagem' => "$nome foi colocado no mercado para " . ($tipo === 'VENDA' ? 'venda' : 'empréstimo') . '. As propostas aparecem aqui.']);
} catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
