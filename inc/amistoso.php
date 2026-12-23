<?php
// Amistosos: ficam numa "temporada de amistosos" da carreira (numero = -(1000 + numero da liga)),
// cada um na sua própria rodada, assim não mexem na tabela do Brasileirão nem na Copa.
const AMISTOSO_VALOR = 300.00;
const AMISTOSO_BASE = 1000;

/** Ids das temporadas ligadas à temporada da liga: liga, copa e amistosos (copa/amistoso podem ser null). */
function temporadasDoAno(PDO $pdo, int $ligaId): array {
    $s = $pdo->prepare('SELECT carreira_id, numero, ano FROM temporadas WHERE id = ?');
    $s->execute([$ligaId]);
    $t = $s->fetch();
    $out = ['liga' => $ligaId, 'copa' => null, 'amistoso' => null,
            'carreira_id' => (int) $t['carreira_id'], 'numero' => (int) $t['numero'], 'ano' => (int) $t['ano']];
    $q = $pdo->prepare('SELECT id, numero FROM temporadas WHERE carreira_id = ? AND numero IN (?, ?)');
    $q->execute([$out['carreira_id'], -$out['numero'], -(AMISTOSO_BASE + $out['numero'])]);
    foreach ($q->fetchAll() as $r) {
        if ((int) $r['numero'] === -$out['numero']) $out['copa'] = (int) $r['id'];
        else $out['amistoso'] = (int) $r['id'];
    }
    return $out;
}

function amistosoTemporada(PDO $pdo, array $t): int {
    if ($t['amistoso']) return (int) $t['amistoso'];
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, ?, ?, 'EM_ANDAMENTO')")
        ->execute([$t['carreira_id'], -(AMISTOSO_BASE + $t['numero']), $t['ano']]);
    return (int) $pdo->lastInsertId();
}

/** Primeiro e último dia em que dá para marcar amistoso: depois do último jogo oficial já disputado e até o fim do Brasileirão. */
function amistosoLimites(PDO $pdo, array $t, int $clube): array {
    $oficiais = array_values(array_filter([$t['liga'], $t['copa']]));
    $ph = implode(',', array_fill(0, count($oficiais), '?'));
    $s = $pdo->prepare("SELECT MAX(data_hora) FROM calendario WHERE temporada_id IN ($ph) AND status = 'FINALIZADA' AND (clube_casa_id = ? OR clube_fora_id = ?)");
    $s->execute(array_merge($oficiais, [$clube, $clube]));
    $ult = $s->fetchColumn();
    $s = $pdo->prepare('SELECT MIN(data_hora), MAX(data_hora) FROM calendario WHERE temporada_id = ? AND (clube_casa_id = ? OR clube_fora_id = ?)');
    $s->execute([$t['liga'], $clube, $clube]);
    [$primeiro, $ultimo] = $s->fetch(PDO::FETCH_NUM);
    if (!$primeiro) return [null, null];
    $min = $ult ? (new DateTime(substr($ult, 0, 10)))->modify('+1 day') : (new DateTime(substr($primeiro, 0, 10)))->modify('-6 days');
    return [$min->format('Y-m-d'), substr($ultimo, 0, 10)];
}
