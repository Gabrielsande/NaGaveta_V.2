<?php
// Playoffs da Série B: 3º x 6º e 4º x 5º (jogo único, melhor campanha em casa; empate vai aos pênaltis).
// GET temporada_id=X&ids=1º,2º,3º,4º,5º,6º  (ids dos clubes na ordem da tabela). Resultado fixo por temporada.
require_once __DIR__ . '/resposta.php';
require_once __DIR__ . '/inc/divisao.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
require_once __DIR__ . '/db.php';

$tempId = (int) ($_GET['temporada_id'] ?? 0);
$ids = array_map('intval', explode(',', (string) ($_GET['ids'] ?? '')));
if ($tempId <= 0 || count($ids) < 6 || count(array_unique($ids)) !== count($ids)) erro('Dados inválidos.', 400);
$car = carreiraDaTemporada($pdo, $tempId, $usuarioId);
if (!$car) erro('Temporada não encontrada.', 404);

garantirTabelaDivisoes($pdo);
$s = $pdo->prepare("SELECT numero FROM temporadas WHERE id = ?");
$s->execute([$tempId]);
$divs = divisoesClubes($pdo, (int) $car['id'], (int) $s->fetchColumn());
foreach ($ids as $id) if (($divs[$id] ?? null) !== 'B') erro('Clube fora da Série B.', 400);

$info = [];
foreach ($pdo->query("SELECT id, nome, sigla FROM clubes")->fetchAll() as $c) $info[$c['id']] = $c;
$jogos = array_map(fn($j) => ['casa' => $info[$j['casa_id']], 'fora' => $info[$j['fora_id']]] + $j,
    playoffsSerieB($pdo, $car, $tempId, $ids));
responder(['sucesso' => true, 'jogos' => $jogos, 'sobem' => [$ids[0], $ids[1], $jogos[0]['vencedor_id'], $jogos[1]['vencedor_id']]]);
