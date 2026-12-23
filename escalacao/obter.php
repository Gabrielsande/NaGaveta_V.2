<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/escalacao.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
$equipeId = filter_var($_GET['equipe_id'] ?? null, FILTER_VALIDATE_INT);
if (!$equipeId || $equipeId <= 0) erro('ID da equipe inválido.');
require_once __DIR__ . '/../db.php';

$s = $pdo->prepare("SELECT id FROM equipes WHERE id = ? AND usuario_id = ?");
$s->execute([$equipeId, $usuarioId]);
if (!$s->fetch()) erro('Equipe não encontrada.', 404);

$formacoes = $pdo->query("SELECT id, nome, goleiros, defensores, meio_campistas, atacantes FROM formacoes ORDER BY id")->fetchAll();
foreach ($formacoes as &$f) {
    $f['id'] = (int) $f['id'];
    $f['slots'] = slotsDaFormacao($f);
    $m = modFormacao($f);
    $f['mod_ataque'] = $m['ataque'];
    $f['mod_defesa'] = $m['defesa'];
}
unset($f);

$s = $pdo->prepare("SELECT id, formacao_id, estilo FROM escalacoes WHERE equipe_id = ? AND modo = 'CARREIRA' AND rodada_id IS NULL ORDER BY id DESC LIMIT 1");
$s->execute([$equipeId]);
$esc = $s->fetch();
$salva = null;
if ($esc) {
    $s = $pdo->prepare("SELECT jogador_id, posicao_campo, numero_camisa FROM escalacao_jogadores WHERE escalacao_id = ?");
    $s->execute([$esc['id']]);
    $jog = $s->fetchAll();
    foreach ($jog as &$j) { $j['jogador_id'] = (int) $j['jogador_id']; }
    unset($j);
    $banco = [];
    try { $s = $pdo->prepare("SELECT jogador_id FROM escalacao_banco WHERE escalacao_id = ? ORDER BY ordem"); $s->execute([$esc['id']]); $banco = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN)); } catch (Throwable $e) {}
    $salva = ['formacao_id' => (int) $esc['formacao_id'], 'estilo' => $esc['estilo'], 'jogadores' => $jog, 'banco' => $banco];
}
responder(['sucesso' => true, 'formacoes' => $formacoes, 'estilos' => ESTILOS_TATICOS, 'escalacao' => $salva]);
