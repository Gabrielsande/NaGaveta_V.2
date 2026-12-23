<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/copa.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
$temporadaId = filter_var($_GET['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/amistoso.php';

$car = carreiraDaTemporada($pdo, $temporadaId, $usuarioId);
if (!$car) erro('Temporada não encontrada.', 404);
$meu = (int) $car['clube_id'];
$t = temporadasDoAno($pdo, $temporadaId);
$tipos = [$t['liga'] => 'LIGA'];
if ($t['copa'] && !copaAguardando($pdo, (int) $t['liga'], (int) $car['id'])) $tipos[$t['copa']] = 'COPA';
if ($t['amistoso']) $tipos[$t['amistoso']] = 'AMISTOSO';
$ids = array_keys($tipos);
$ph = implode(',', array_fill(0, count($ids), '?'));

$s = $pdo->prepare("SELECT ca.id, ca.temporada_id, ca.rodada, ca.data_hora, ca.local_partida, ca.gols_casa, ca.gols_fora, ca.status,
        casa.id AS clube_casa_id, casa.nome AS clube_casa, casa.sigla AS sigla_casa,
        fora.id AS clube_fora_id, fora.nome AS clube_fora, fora.sigla AS sigla_fora
    FROM calendario ca
    INNER JOIN clubes casa ON casa.id = ca.clube_casa_id
    INNER JOIN clubes fora ON fora.id = ca.clube_fora_id
    WHERE ca.temporada_id IN ($ph) AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)
    ORDER BY ca.data_hora, ca.id");
$s->execute(array_merge($ids, [$meu, $meu]));
$jogos = $s->fetchAll();
foreach ($jogos as &$j) {
    $j['tipo'] = $tipos[(int) $j['temporada_id']];
    $j['rodada'] = (int) $j['rodada'];
    foreach (['id', 'clube_casa_id', 'clube_fora_id'] as $k) $j[$k] = (int) $j[$k];
    foreach (['gols_casa', 'gols_fora'] as $k) if ($j[$k] !== null) $j[$k] = (int) $j[$k];
    if ($j['tipo'] === 'LIGA') $j['rotulo'] = 'Brasileirão · Rodada ' . $j['rodada'];
    elseif ($j['tipo'] === 'COPA') $j['rotulo'] = 'Copa do Brasil · ' . copaNomeRodada($j['rodada']);
    else $j['rotulo'] = 'Amistoso';
}
unset($j);
[$min, $max] = amistosoLimites($pdo, $t, $meu);
responder(['sucesso' => true, 'jogos' => $jogos, 'amistoso' => ['valor' => AMISTOSO_VALOR, 'min' => $min, 'max' => $max]]);
