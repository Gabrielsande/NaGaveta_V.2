<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$jogadorId = filter_var($d['jogador_id'] ?? null, FILTER_VALIDATE_INT);
$anos = filter_var($d['temporadas'] ?? null, FILTER_VALIDATE_INT);
if (!$equipeId || $equipeId <= 0 || !$jogadorId || $jogadorId <= 0) erro('Dados inválidos.');
if (!$anos || $anos < 1 || $anos > 3) erro('Escolha de 1 a 3 temporadas.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/elenco.php';
try {
    $pdo->beginTransaction();
    $ctx = contextoEquipe($pdo, $equipeId, $usuarioId);
    if (!$ctx) { $pdo->rollBack(); erro('Carreira não encontrada.', 404); }
    $s = $pdo->prepare('SELECT saldo FROM equipes WHERE id = ? FOR UPDATE'); $s->execute([$equipeId]);
    $saldo = (float) $s->fetchColumn();
    $s = $pdo->prepare("SELECT e.id, e.contrato_ate, j.preco_base, j.nome FROM elenco e INNER JOIN jogadores j ON j.id = e.jogador_id
        WHERE e.equipe_id = ? AND e.jogador_id = ? AND e.ativo = 1 FOR UPDATE");
    $s->execute([$equipeId, $jogadorId]);
    $e = $s->fetch();
    if (!$e) { $pdo->rollBack(); erro('Jogador não encontrado no elenco.', 404); }
    $atual = $e['contrato_ate'] !== null ? (int) $e['contrato_ate'] : $ctx['numero'] + 1;
    $novo = max($atual, $ctx['numero']) + $anos;
    if ($novo > $ctx['numero'] + 5) { $pdo->rollBack(); erro('O contrato já está longo o bastante (máximo de 5 temporadas).', 409); }
    $custo = custoRenovacaoAno((float) $e['preco_base']) * $anos;
    if ($saldo < $custo) { $pdo->rollBack(); erro('Saldo insuficiente. A renovação custa R$ ' . number_format($custo, 2, ',', '.') . '.', 400); }
    $pdo->prepare('UPDATE equipes SET saldo = saldo - ? WHERE id = ?')->execute([$custo, $equipeId]);
    $pdo->prepare('UPDATE elenco SET contrato_ate = ? WHERE id = ?')->execute([$novo, $e['id']]);
    $pdo->commit();
    responder(['sucesso' => true, 'mensagem' => $e['nome'] . ' renovado até ' . ($ctx['ano'] + ($novo - $ctx['numero'])) . '.', 'custo' => $custo]);
} catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
