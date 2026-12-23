<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/copa.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
$temporadaId = filter_var($_GET['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.');
require_once __DIR__ . '/../db.php';
$car = carreiraDaTemporada($pdo, $temporadaId, $usuarioId);
if (!$car) erro('Temporada não encontrada.', 404);
try {
    $pdo->beginTransaction();
    copaSincronizar($pdo, $temporadaId, (int) $car['id'], (int) $car['clube_id'], (int) $car['equipe_id'], false);
    $pdo->commit();
} catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); error_log('[copa listar] ' . $e->getMessage()); }

$aguardando = copaAguardando($pdo, $temporadaId, (int) $car['id']);
$datas = copaDatas($pdo, $temporadaId);
if ($aguardando) responder(['sucesso' => true, 'datas' => $datas, 'sorteio_em' => $aguardando, 'proxima' => null, 'copa' => null, 'confrontos' => []]);

$s = $pdo->prepare("SELECT id, status, campeao_id FROM copas WHERE temporada_id = ? LIMIT 1");
$s->execute([$temporadaId]);
$copa = $s->fetch();
if (!$copa) erro('Copa não encontrada.', 404);

$tc = copaTemporada($pdo, (int) $car['id'], $temporadaId);
$s = $pdo->prepare("
    SELECT cc.id, cc.fase, cc.jogo, cc.gols_casa, cc.gols_fora, cc.penaltis_casa, cc.penaltis_fora, cc.vencedor_id, cc.status,
           casa.id AS clube_casa_id, casa.nome AS clube_casa, casa.sigla AS sigla_casa,
           fora.id AS clube_fora_id, fora.nome AS clube_fora, fora.sigla AS sigla_fora,
           (SELECT ca.gols_casa FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') AND ca.clube_casa_id = cc.clube_casa_id AND ca.clube_fora_id = cc.clube_fora_id LIMIT 1) AS ida_gols_casa,
           (SELECT ca.gols_fora FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') AND ca.clube_casa_id = cc.clube_casa_id AND ca.clube_fora_id = cc.clube_fora_id LIMIT 1) AS ida_gols_fora,
           (SELECT ca.gols_casa FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') + 10 AND ca.clube_casa_id = cc.clube_fora_id AND ca.clube_fora_id = cc.clube_casa_id LIMIT 1) AS volta_gols_casa,
           (SELECT ca.gols_fora FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') + 10 AND ca.clube_casa_id = cc.clube_fora_id AND ca.clube_fora_id = cc.clube_casa_id LIMIT 1) AS volta_gols_fora,
           (SELECT ca.status FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') AND ca.clube_casa_id = cc.clube_casa_id AND ca.clube_fora_id = cc.clube_fora_id LIMIT 1) AS ida_status,
           (SELECT ca.status FROM calendario ca WHERE ca.temporada_id = ? AND ca.rodada = FIELD(cc.fase,'PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') + 10 AND ca.clube_casa_id = cc.clube_fora_id AND ca.clube_fora_id = cc.clube_casa_id LIMIT 1) AS volta_status
    FROM copa_confrontos cc
    INNER JOIN clubes casa ON casa.id = cc.clube_casa_id
    INNER JOIN clubes fora ON fora.id = cc.clube_fora_id
    WHERE cc.copa_id = ?
    ORDER BY FIELD(cc.fase, 'PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL'), cc.jogo
");
$s->execute([$tc, $tc, $tc, $tc, $tc, $tc, $copa['id']]);
$conf = $s->fetchAll();
foreach ($conf as &$c) {
    foreach (['id','jogo','gols_casa','gols_fora','penaltis_casa','penaltis_fora','vencedor_id','clube_casa_id','clube_fora_id','ida_gols_casa','ida_gols_fora','volta_gols_casa','volta_gols_fora'] as $k) {
        if ($c[$k] !== null) $c[$k] = (int) $c[$k];
    }
}
unset($c);
$s = $pdo->prepare("SELECT COUNT(*) FROM copa_participantes WHERE copa_id = ?");
$s->execute([$copa['id']]);
$participantesTotal = (int) $s->fetchColumn();
$s = $pdo->prepare("SELECT cp.clube_id AS id, cl.nome, cl.sigla FROM copa_participantes cp INNER JOIN clubes cl ON cl.id = cp.clube_id WHERE cp.copa_id = ? AND cp.isento_primeira = 1 ORDER BY cp.id");
$s->execute([$copa['id']]);
$isentos = $s->fetchAll();
foreach ($isentos as &$isento) $isento['id'] = (int) $isento['id'];
unset($isento);
$s = $pdo->prepare("SELECT ca.id, ca.rodada, ca.data_hora, ca.local_partida, ca.status,
        casa.id AS clube_casa_id, casa.nome AS clube_casa, casa.sigla AS sigla_casa,
        fora.id AS clube_fora_id, fora.nome AS clube_fora, fora.sigla AS sigla_fora
    FROM calendario ca INNER JOIN clubes casa ON casa.id = ca.clube_casa_id INNER JOIN clubes fora ON fora.id = ca.clube_fora_id
    WHERE ca.temporada_id = ? AND ca.status <> 'FINALIZADA' AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)
    ORDER BY ca.data_hora LIMIT 1");
$s->execute([$tc, (int) $car['clube_id'], (int) $car['clube_id']]);
$prox = $s->fetch() ?: null;
if ($prox) {
    foreach (['id','rodada','clube_casa_id','clube_fora_id'] as $k) $prox[$k] = (int) $prox[$k];
    $prox['fase_nome'] = copaNomeRodada($prox['rodada']);
}
responder(['sucesso' => true, 'datas' => $datas, 'proxima' => $prox, 'copa' => ['id' => (int) $copa['id'], 'status' => $copa['status'], 'campeao_id' => $copa['campeao_id'] !== null ? (int) $copa['campeao_id'] : null], 'participantes_total' => $participantesTotal, 'isentos' => $isentos, 'confrontos' => $conf]);
