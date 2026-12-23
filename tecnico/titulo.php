<?php
// Confere no servidor se o clube do técnico foi campeão e registra o título (novo=true só na 1ª vez).
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$uid = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/tecnico.php';
require_once __DIR__ . '/../inc/copa.php';
$d = lerEntrada();
$tipo = strtoupper((string) ($d['tipo'] ?? ''));
if (!in_array($tipo, ['LIGA', 'COPA'], true)) erro('Tipo inválido.');
tecTabela($pdo);
$c = tecCarreira($pdo, $uid);
if (!$c || !$c['temporada_id']) responder(['sucesso' => true, 'novo' => false]);
$tid = (int) $c['temporada_id']; $meu = (int) $c['clube_id']; $campeao = null;

if ($tipo === 'LIGA') {
    $s = $pdo->prepare("SELECT COUNT(*) FROM calendario WHERE temporada_id = ? AND status <> 'FINALIZADA'");
    $s->execute([$tid]);
    if ((int) $s->fetchColumn() > 0) responder(['sucesso' => true, 'novo' => false]);
    $s = $pdo->prepare("SELECT clube_casa_id a, clube_fora_id b, gols_casa gc, gols_fora gf FROM calendario WHERE temporada_id = ? AND status = 'FINALIZADA'");
    $s->execute([$tid]);
    $t = [];
    foreach ($s->fetchAll() as $p) {
        foreach ([[$p['a'], $p['gc'], $p['gf']], [$p['b'], $p['gf'], $p['gc']]] as [$k, $pro, $con]) {
            $t[$k] ??= ['id' => (int) $k, 'p' => 0, 'v' => 0, 's' => 0, 'g' => 0];
            $t[$k]['p'] += $pro > $con ? 3 : ($pro == $con ? 1 : 0);
            $t[$k]['v'] += $pro > $con ? 1 : 0;
            $t[$k]['s'] += $pro - $con; $t[$k]['g'] += $pro;
        }
    }
    if ($t) {
        usort($t, fn($x, $y) => [$y['p'], $y['v'], $y['s'], $y['g']] <=> [$x['p'], $x['v'], $x['s'], $x['g']]);
        $campeao = $t[0]['id'];
    }
} else {
    try { $pdo->beginTransaction(); copaSincronizar($pdo, $tid, (int) $c['carreira_id'], $meu, (int) $c['equipe_id'], false); $pdo->commit(); }
    catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); }
    $s = $pdo->prepare("SELECT campeao_id FROM copas WHERE temporada_id = ? LIMIT 1");
    $s->execute([$tid]);
    $campeao = (int) $s->fetchColumn() ?: null;
}
if ($campeao !== $meu) responder(['sucesso' => true, 'novo' => false]);
$i = $pdo->prepare("INSERT IGNORE INTO tecnico_titulos (usuario_id, tipo, clube_id, ano) VALUES (?,?,?,?)");
$i->execute([$uid, $tipo, $meu, (int) $c['ano']]);
responder(['sucesso' => true, 'novo' => $i->rowCount() === 1, 'clube' => $c['clube'], 'sigla' => $c['sigla'], 'ano' => (int) $c['ano']]);
