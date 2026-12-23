<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';
require_once __DIR__ . '/../inc/sim.php';
require_once __DIR__ . '/../inc/estatisticas.php';
require_once __DIR__ . '/../inc/copa.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) erro('ID da partida inválido.');
require_once __DIR__ . '/../db.php';

try {
    garantirTabelaEventos($pdo); // DDL fora da transação
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("
        SELECT ca.id, ca.temporada_id, ca.status, ca.clube_casa_id, ca.clube_fora_id, c.clube_id AS meu_clube, c.equipe_id, c.id AS carreira_id, t.numero AS temp_numero
        FROM calendario ca
        INNER JOIN temporadas t ON t.id = ca.temporada_id
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE ca.id = ? AND c.usuario_id = ?
        FOR UPDATE
    ");
    $stmt->execute([$id, $usuarioId]);
    $p = $stmt->fetch();
    if (!$p) throw new AgendaException('Partida não encontrada.', 404);
    if (!in_array($p['status'], ['AGENDADA', 'EM_ANDAMENTO'], true)) {
        throw new AgendaException('Partida já finalizada.', 409);
    }
    $fc = forcaClube($pdo, (int) $p['clube_casa_id'], (int) $p['meu_clube'], (int) $p['equipe_id']);
    $ff = forcaClube($pdo, (int) $p['clube_fora_id'], (int) $p['meu_clube'], (int) $p['equipe_id']);
    [$gc, $gf] = placar($fc, $ff,
        taticaClube($pdo, (int) $p['clube_casa_id'], (int) $p['meu_clube'], (int) $p['equipe_id']),
        taticaClube($pdo, (int) $p['clube_fora_id'], (int) $p['meu_clube'], (int) $p['equipe_id']));
    $pdo->prepare("UPDATE calendario SET gols_casa = ?, gols_fora = ?, status = 'FINALIZADA' WHERE id = ?")->execute([$gc, $gf, $id]);
    registrarEventosSimulados($pdo, $id, (int) $p['temporada_id'], (int) $p['clube_casa_id'], (int) $p['clube_fora_id'], $gc, $gf, (int) $p['meu_clube'], (int) $p['equipe_id']);
    // partida da Copa do Brasil: avança o chaveamento (igual ao jogo ao vivo)
    if ((int) $p['temp_numero'] < 0 && (int) $p['temp_numero'] > -1000) {
        $q = $pdo->prepare('SELECT id FROM temporadas WHERE carreira_id = ? AND numero = ?');
        $q->execute([(int) $p['carreira_id'], -((int) $p['temp_numero'])]);
        $ligaId = (int) $q->fetchColumn();
        if ($ligaId) copaSincronizar($pdo, $ligaId, (int) $p['carreira_id'], (int) $p['meu_clube'], (int) $p['equipe_id'], false);
    }
    $pdo->commit();
    responder(['sucesso' => true, 'partida' => ['id' => $id, 'gols_casa' => $gc, 'gols_fora' => $gf, 'status' => 'FINALIZADA']]);
} catch (AgendaException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    erro($e->getMessage(), $e->httpStatus);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
