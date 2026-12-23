<?php
// Disputa de pênaltis do seu time na Copa do Brasil.
// GET: diz se há disputa pendente. POST {lado: E|M|D}: bate (ou defende) a próxima cobrança.
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/copa.php';
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';
iniciarSessao();

$s = $pdo->prepare("SELECT c.id carreira_id, c.clube_id, c.equipe_id, t.id temporada_id FROM carreiras c
    INNER JOIN temporadas t ON t.carreira_id = c.id AND t.numero > 0
    WHERE c.usuario_id = ? AND c.status = 'ATIVA' ORDER BY t.numero DESC LIMIT 1");
$s->execute([$usuarioId]);
$car = $s->fetch();
if (!$car) responder(['sucesso' => true, 'pendente' => null]);
$meu = (int) $car['clube_id'];

$s = $pdo->prepare("SELECT cp.id copa_id, tc.id tc FROM copas cp
    INNER JOIN temporadas tc ON tc.carreira_id = ? AND tc.numero = -(SELECT numero FROM temporadas WHERE id = cp.temporada_id)
    WHERE cp.temporada_id = ? LIMIT 1");
$s->execute([$car['carreira_id'], $car['temporada_id']]);
$cp = $s->fetch();
$j = null;
foreach ($cp ? copaDecididos($pdo, (int) $cp['tc'], (int) $cp['copa_id']) : [] as $c) {
    if ((int) $c['gols_casa'] === (int) $c['gols_fora'] && in_array($meu, [(int) $c['clube_casa_id'], (int) $c['clube_fora_id']], true)) { $j = $c; break; }
}
if (!$j) responder(['sucesso' => true, 'pendente' => null]);
$n = $pdo->prepare("SELECT nome, sigla FROM clubes WHERE id = ?");
foreach (['casa', 'fora'] as $lado) {
    $n->execute([$j["clube_{$lado}_id"]]);
    $cl = $n->fetch();
    $j[$lado] = $cl['nome'];
    $j["sigla_$lado"] = $cl['sigla'];
}

$chave = 'pen_' . $j['id'];
$e = $_SESSION[$chave] ?? ['eu' => [], 'adv' => []];
$casa = (int) $j['clube_casa_id'] === $meu;
$info = [
    'fase' => COPA_NOMES[$j['fase']], 'placar' => (int) $j['gols_casa'],
    'eu' => ['nome' => $casa ? $j['casa'] : $j['fora'], 'sigla' => $casa ? $j['sigla_casa'] : $j['sigla_fora']],
    'adv' => ['nome' => $casa ? $j['fora'] : $j['casa'], 'sigla' => $casa ? $j['sigla_fora'] : $j['sigla_casa']],
];
if ($_SERVER['REQUEST_METHOD'] === 'GET') responder(['sucesso' => true, 'pendente' => $info + ['eu_c' => $e['eu'], 'adv_c' => $e['adv']]]);

exigirMetodo('POST');
$lado = lerEntrada()['lado'] ?? '';
if (!in_array($lado, ['E', 'M', 'D'], true)) erro('Escolha esquerda, meio ou direita.');

$minhaVez = count($e['eu']) === count($e['adv']); // você bate primeiro
$outro = ['E', 'M', 'D'][random_int(0, 2)];
$chute = $minhaVez ? $lado : $outro;
$goleiro = $minhaVez ? $outro : $lado;
$sorte = random_int(1, 100);
$gol = $chute === $goleiro ? $sorte <= 25 : $sorte <= 93;
$e[$minhaVez ? 'eu' : 'adv'][] = $gol ? 1 : 0;

// terminou? melhor de 5 e depois alternadas
$a = array_sum($e['eu']); $b = array_sum($e['adv']);
$na = count($e['eu']); $nb = count($e['adv']);
$fim = ($na <= 5 && $nb <= 5 && ($a > $b + (5 - $nb) || $b > $a + (5 - $na)))
    || ($na === $nb && $na >= 5 && $a !== $b);

if ($fim) {
    try {
        $pdo->beginTransaction();
        $u = $pdo->prepare("UPDATE copa_confrontos SET gols_casa = ?, gols_fora = ?, penaltis_casa = ?, penaltis_fora = ?,
            vencedor_id = ?, status = 'FINALIZADO' WHERE id = ? AND status = 'AGENDADO'");
        $venceu = $a > $b;
        $u->execute([$j['gols_casa'], $j['gols_fora'], $casa ? $a : $b, $casa ? $b : $a,
            $venceu === $casa ? $j['clube_casa_id'] : $j['clube_fora_id'], $j['id']]);
        copaSincronizar($pdo, (int) $car['temporada_id'], (int) $car['carreira_id'], $meu, (int) $car['equipe_id'], false);
        $pdo->commit();
    } catch (Throwable $x) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('[penaltis] ' . $x->getMessage());
        erro('Erro ao salvar os pênaltis.', 500);
    }
    unset($_SESSION[$chave]);
} else {
    $_SESSION[$chave] = $e;
}
responder(['sucesso' => true, 'chute' => $chute, 'goleiro' => $goleiro, 'gol' => $gol, 'minha_vez' => $minhaVez,
    'fim' => $fim, 'venceu' => $fim && $a > $b, 'eu_c' => $e['eu'], 'adv_c' => $e['adv']]);
