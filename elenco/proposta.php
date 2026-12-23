<?php
// Aceita ou recusa uma proposta de outro clube por um jogador listado.
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$propostaId = filter_var($d['proposta_id'] ?? null, FILTER_VALIDATE_INT);
$acao = ($d['acao'] ?? '') === 'ACEITAR' ? 'ACEITAR' : 'RECUSAR';
if (!$equipeId || $equipeId <= 0 || !$propostaId || $propostaId <= 0) erro('Dados inválidos.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/elenco.php';
try {
    $pdo->beginTransaction();
    $ctx = contextoEquipe($pdo, $equipeId, $usuarioId);
    if (!$ctx) { $pdo->rollBack(); erro('Carreira não encontrada.', 404); }
    $pdo->prepare('SELECT id FROM equipes WHERE id = ? FOR UPDATE')->execute([$equipeId]);
    $s = $pdo->prepare("SELECT p.id, p.valor, p.clube_id, l.id AS lid, l.jogador_id, l.tipo, c.nome AS clube, j.nome AS jogador, j.posicao
        FROM propostas p INNER JOIN listagens l ON l.id = p.listagem_id INNER JOIN clubes c ON c.id = p.clube_id INNER JOIN jogadores j ON j.id = l.jogador_id
        WHERE p.id = ? AND l.equipe_id = ? FOR UPDATE");
    $s->execute([$propostaId, $equipeId]);
    $p = $s->fetch();
    if (!$p) { $pdo->rollBack(); erro('Proposta não encontrada.', 404); }

    if ($acao === 'RECUSAR') {
        $pdo->prepare('DELETE FROM propostas WHERE id = ?')->execute([$propostaId]);
        $pdo->commit();
        responder(['sucesso' => true, 'mensagem' => 'Proposta do ' . $p['clube'] . ' recusada.']);
    }

    $s = $pdo->prepare("SELECT e.id FROM elenco e WHERE e.equipe_id = ? AND e.jogador_id = ? AND e.ativo = 1 FOR UPDATE");
    $s->execute([$equipeId, $p['jogador_id']]);
    $eid = $s->fetchColumn();
    if (!$eid) { $pdo->rollBack(); erro('Jogador não está mais no elenco.', 409); }
    $s = $pdo->prepare("SELECT COUNT(*) AS n, SUM(j.posicao = ?) AS mesma FROM elenco e INNER JOIN jogadores j ON j.id = e.jogador_id WHERE e.equipe_id = ? AND e.ativo = 1");
    $s->execute([$p['posicao'], $equipeId]);
    $c = $s->fetch();
    if ((int) $c['n'] <= 11) { $pdo->rollBack(); erro('O elenco precisa ter pelo menos 11 jogadores.', 409); }
    if ($p['posicao'] === 'GOL' && (int) $c['mesma'] <= 1) { $pdo->rollBack(); erro('Você precisa ficar com pelo menos um goleiro.', 409); }

    $valor = (float) $p['valor'];
    $pdo->prepare('UPDATE elenco SET ativo = 0 WHERE id = ?')->execute([$eid]);
    if ($p['tipo'] === 'EMPRESTIMO') {
        $pdo->prepare('INSERT INTO emprestimos (equipe_id, jogador_id, elenco_id, clube_destino_id, ate_temporada, valor) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$equipeId, $p['jogador_id'], $eid, $p['clube_id'], $ctx['numero'], $valor]);
    }
    $pdo->prepare('UPDATE equipes SET saldo = saldo + ? WHERE id = ?')->execute([$valor, $equipeId]);
    tirarDaEscalacao($pdo, $equipeId, (int) $p['jogador_id']);
    $pdo->prepare('DELETE FROM propostas WHERE listagem_id = ?')->execute([$p['lid']]);
    $pdo->prepare('DELETE FROM listagens WHERE id = ?')->execute([$p['lid']]);
    $pdo->commit();
    $brl = 'R$ ' . number_format($valor, 2, ',', '.');
    responder(['sucesso' => true, 'mensagem' => $p['tipo'] === 'VENDA'
        ? $p['jogador'] . ' vendido ao ' . $p['clube'] . " por $brl."
        : $p['jogador'] . ' emprestado ao ' . $p['clube'] . " (recebeu $brl). Volta no fim da temporada."]);
} catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
