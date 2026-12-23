<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/escalacao.php';
exigirMetodo('POST', 'PUT');
$usuarioId = exigirLogin();
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$formacaoId = filter_var($d['formacao_id'] ?? null, FILTER_VALIDATE_INT);
$lista = $d['jogadores'] ?? null;
$estilo = strtoupper((string) ($d['estilo'] ?? 'EQUILIBRADO'));
if (!isset(ESTILOS_TATICOS[$estilo])) erro('Estilo de jogo inválido.');
if (!$equipeId || $equipeId <= 0 || !$formacaoId || $formacaoId <= 0 || !is_array($lista)) erro('Dados inválidos.');
require_once __DIR__ . '/../db.php';
bancoTabela($pdo);
$banco = array_values(array_unique(array_filter(array_map(fn($x) => filter_var($x, FILTER_VALIDATE_INT), (array) ($d['banco'] ?? [])))));
if (count($banco) > 9) erro('O banco de reservas aceita no máximo 9 jogadores.');

try {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT id FROM equipes WHERE id = ? AND usuario_id = ? FOR UPDATE");
    $s->execute([$equipeId, $usuarioId]);
    if (!$s->fetch()) { $pdo->rollBack(); erro('Equipe não encontrada.', 404); }

    $s = $pdo->prepare("SELECT * FROM formacoes WHERE id = ?");
    $s->execute([$formacaoId]);
    $f = $s->fetch();
    if (!$f) { $pdo->rollBack(); erro('Formação inválida.'); }
    $slots = slotsDaFormacao($f);

    $mapa = [];
    $nums = [];
    foreach ($lista as $it) {
        $slot = (string) ($it['posicao_campo'] ?? '');
        $jid = filter_var($it['jogador_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$jid || $jid <= 0 || isset($mapa[$slot])) { $pdo->rollBack(); erro('Escalação inválida.'); }
        $mapa[$slot] = $jid;
        $n = filter_var($it['numero_camisa'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
        if ($n !== false && $n !== null) $nums[$slot] = $n;
    }
    if (count($nums) !== count(array_unique($nums))) { $pdo->rollBack(); erro('Há números de camisa repetidos na escalação.'); }
    $chaves = array_keys($mapa); sort($chaves); $esperado = $slots; sort($esperado);
    if ($chaves !== $esperado) { $pdo->rollBack(); erro('A escalação deve preencher exatamente as ' . count($slots) . ' posições da formação.'); }
    if (count(array_unique($mapa)) !== count($mapa)) { $pdo->rollBack(); erro('Jogador repetido na escalação.'); }

    $s = $pdo->prepare("SELECT j.id, j.posicao FROM elenco e INNER JOIN jogadores j ON j.id = e.jogador_id WHERE e.equipe_id = ? AND e.ativo = 1");
    $s->execute([$equipeId]);
    $pos = array_column($s->fetchAll(), 'posicao', 'id');
    foreach ($mapa as $slot => $jid) {
        if (!isset($pos[$jid])) { $pdo->rollBack(); erro('Jogador fora do elenco.', 409); }
    }

    foreach ($banco as $bid) {
        if (!isset($pos[$bid])) { $pdo->rollBack(); erro('Reserva fora do elenco.', 409); }
        if (in_array($bid, $mapa, true)) { $pdo->rollBack(); erro('Um titular não pode estar no banco.', 409); }
    }
    $s = $pdo->prepare("SELECT id FROM escalacoes WHERE equipe_id = ? AND modo = 'CARREIRA' AND rodada_id IS NULL");
    $s->execute([$equipeId]);
    foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $eid) {
        $pdo->prepare("DELETE FROM escalacao_banco WHERE escalacao_id = ?")->execute([$eid]);
        $pdo->prepare("DELETE FROM escalacao_jogadores WHERE escalacao_id = ?")->execute([$eid]);
        $pdo->prepare("DELETE FROM escalacoes WHERE id = ?")->execute([$eid]);
    }
    $pdo->prepare("INSERT INTO escalacoes (equipe_id, rodada_id, formacao_id, modo, estilo) VALUES (?, NULL, ?, 'CARREIRA', ?)")->execute([$equipeId, $formacaoId, $estilo]);
    $eid = (int) $pdo->lastInsertId();
    $ins = $pdo->prepare("INSERT INTO escalacao_jogadores (escalacao_id, jogador_id, posicao_campo, numero_camisa) VALUES (?, ?, ?, ?)");
    foreach ($slots as $i => $slot) $ins->execute([$eid, $mapa[$slot], $slot, $nums[$slot] ?? ($i + 1)]);
    $ib = $pdo->prepare("INSERT INTO escalacao_banco (escalacao_id, jogador_id, ordem) VALUES (?, ?, ?)");
    foreach ($banco as $i => $bid) $ib->execute([$eid, $bid, $i]);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
responder(['sucesso' => true, 'mensagem' => 'Escalação salva com sucesso!']);