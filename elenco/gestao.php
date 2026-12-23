<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
$equipeId = filter_var($_GET['equipe_id'] ?? null, FILTER_VALIDATE_INT);
if (!$equipeId || $equipeId <= 0) erro('ID da equipe inválido.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/elenco.php';

$ctx = contextoEquipe($pdo, $equipeId, $usuarioId);
if (!$ctx) erro('Carreira não encontrada.', 404);
$s = $pdo->prepare('SELECT saldo FROM equipes WHERE id = ?'); $s->execute([$equipeId]);
$saldo = (float) $s->fetchColumn();

$s = $pdo->prepare("SELECT e.id AS elenco_id, e.preco_compra, e.contrato_ate, j.id AS jogador_id, j.nome AS jogador, j.posicao, j.forca, j.preco_base, j.idade, j.pais
    FROM elenco e INNER JOIN jogadores j ON j.id = e.jogador_id
    WHERE e.equipe_id = ? AND e.ativo = 1
    ORDER BY FIELD(j.posicao, 'GOL','ZAG','LAT','MEI','ATA'), j.forca DESC, j.nome");
$s->execute([$equipeId]);
$jog = $s->fetchAll();
foreach ($jog as &$j) {
    $ate = $j['contrato_ate'] !== null ? (int) $j['contrato_ate'] : $ctx['numero'] + 1;
    $j['elenco_id'] = (int) $j['elenco_id']; $j['jogador_id'] = (int) $j['jogador_id']; $j['forca'] = (int) $j['forca'];
    $j['idade'] = (int) $j['idade'] + $ctx['numero'] - 1;
    $j['contrato_ano'] = $ctx['ano'] + ($ate - $ctx['numero']);
    $j['vence'] = $ate <= $ctx['numero'];
    $j['valor_venda'] = (float) $j['preco_compra'];
    $j['custo_renovacao_ano'] = custoRenovacaoAno((float) $j['preco_base']);
    $j['valor_emprestimo'] = valorEmprestimo((float) $j['preco_base']);
    unset($j['preco_compra'], $j['preco_base'], $j['contrato_ate']);
}
unset($j);

$lst = [];
try {
    $s = $pdo->prepare("SELECT l.id, l.jogador_id, l.tipo FROM listagens l WHERE l.equipe_id = ?");
    $s->execute([$equipeId]);
    foreach ($s->fetchAll() as $l) {
        $q = $pdo->prepare("SELECT p.id, p.valor, c.nome AS clube FROM propostas p INNER JOIN clubes c ON c.id = p.clube_id WHERE p.listagem_id = ? ORDER BY p.valor DESC");
        $q->execute([$l['id']]);
        $props = $q->fetchAll();
        foreach ($props as &$pp) { $pp['id'] = (int) $pp['id']; $pp['valor'] = (float) $pp['valor']; }
        unset($pp);
        $lst[(int) $l['jogador_id']] = ['tipo' => $l['tipo'], 'propostas' => $props];
    }
} catch (Throwable $e) { error_log('[gestao listagens] ' . $e->getMessage()); }
foreach ($jog as &$j) { $j['listagem'] = $lst[$j['jogador_id']] ?? null; }
unset($j);

$s = $pdo->prepare("SELECT em.jogador_id, j.nome AS jogador, j.posicao, j.forca, c.nome AS clube_destino
    FROM emprestimos em INNER JOIN jogadores j ON j.id = em.jogador_id INNER JOIN clubes c ON c.id = em.clube_destino_id
    WHERE em.equipe_id = ? ORDER BY j.nome");
$s->execute([$equipeId]);
$emp = $s->fetchAll();
foreach ($emp as &$x) { $x['jogador_id'] = (int) $x['jogador_id']; $x['forca'] = (int) $x['forca']; }
unset($x);

responder(['sucesso' => true, 'saldo' => $saldo, 'temporada' => ['numero' => $ctx['numero'], 'ano' => $ctx['ano']],
    'jogadores' => $jog, 'emprestados' => $emp]);
