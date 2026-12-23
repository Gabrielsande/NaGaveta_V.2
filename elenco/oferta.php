<?php
// Mercado realista: os clubes só vendem/emprestam quem não usam ou quando precisam de caixa.
// Por temporada e por jogador (fixo, sem sorteio a cada acesso):
//  - Titular (dentro do XI do clube): não negociável, exceto se o clube precisa de caixa e ele não é um dos 3 maiores ídolos (aí só vende, mais caro)
//  - Reserva: vende, empresta ou os dois; se for peça importante (força alta), pode ser inegociável
//  - Fora dos planos (além da profundidade do elenco): vende e empresta, mais barato
//  - Clube "precisa de caixa" (mais comum na Série B): vende reservas com desconto
// GET  ?equipe_id=X[&clube_id=Y]   -> situação dos jogadores (+ clubes que precisam de caixa)
// POST {equipe_id, jogador_id, tipo: COMPRA, valor}  -> oferta; aceita se valor >= pedido do clube (o pedido não é revelado)
// POST {equipe_id, jogador_id, tipo: EMPRESTIMO}     -> empréstimo até o fim da temporada, pela taxa
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/elenco.php';
require_once __DIR__ . '/../inc/divisao.php';
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';
garantirTabelaDivisoes($pdo);
$brl = fn(float $v) => 'R$ ' . number_format($v, 2, ',', '.');

function mapaNegocios(PDO $pdo, int $temp, ?int $clubeId = null, array $divs = []): array {
    $titular = ['GOL' => 1, 'ZAG' => 2, 'LAT' => 2, 'MEI' => 3, 'ATA' => 3];
    $fundo = ['GOL' => 2, 'ZAG' => 4, 'LAT' => 4, 'MEI' => 5, 'ATA' => 4];
    $sql = "SELECT j.id, j.clube_id, j.posicao, j.forca, j.preco_base, c.divisao FROM jogadores j
        INNER JOIN clubes c ON c.id = j.clube_id WHERE j.ativo = 1" . ($clubeId ? ' AND j.clube_id = ?' : '') . " ORDER BY j.clube_id, j.forca DESC, j.id";
    $s = $pdo->prepare($sql);
    $s->execute($clubeId ? [$clubeId] : []);
    $porClube = [];
    foreach ($s->fetchAll() as $j) $porClube[(int) $j['clube_id']][] = $j;

    $sit = []; $caixa = [];
    foreach ($porClube as $cid => $lista) {
        $div = $divs[$cid] ?? $lista[0]['divisao'];
        $precisa = crc32("caixa-$temp-$cid") % 100 < ($div === 'B' ? 45 : 25);
        if ($precisa) $caixa[$cid] = true;
        $idolos = array_map(fn($j) => (int) $j['id'], array_slice($lista, 0, 3));
        $rank = [];
        foreach ($lista as $j) {
            $id = (int) $j['id']; $pos = $j['posicao']; $forca = (int) $j['forca']; $base = (float) $j['preco_base'];
            $r = $rank[$pos] = ($rank[$pos] ?? 0) + 1;
            $venda = false; $emp = false; $motivo = 'Titular absoluto'; $mult = 1.0; $taxa = valorEmprestimo($base);
            if ($r <= ($titular[$pos] ?? 1)) {
                if ($precisa && !in_array($id, $idolos, true) && crc32("tit$id-$temp") % 100 < 50) {
                    $venda = true; $motivo = 'Clube precisa de caixa'; $mult = 1.10 + (crc32("oferta$id") % 21) / 100;
                }
            } elseif ($r <= ($fundo[$pos] ?? 3)) {
                $motivo = 'Peça importante do elenco';
                if (crc32("res$id-$temp") % 100 >= ($forca >= 80 ? 35 : 15)) {
                    $t = crc32("tp$id-$temp") % 100;
                    if ($t < 30) { $emp = true; $motivo = 'Precisa de minutos'; }
                    elseif ($t < 55) { $venda = true; $motivo = 'Reserva'; }
                    else { $venda = $emp = true; $motivo = 'Reserva'; }
                    $mult = 0.90 + (crc32("oferta$id") % 21) / 100;
                    if ($precisa) { $venda = true; $motivo = 'Clube precisa de caixa'; $mult -= 0.08; }
                }
            } else {
                $venda = $emp = true; $motivo = 'Fora dos planos'; $taxa = round($taxa * 0.7, 2);
                $mult = 0.80 + (crc32("oferta$id") % 16) / 100 - ($precisa ? 0.05 : 0);
            }
            $sit[$id] = ['venda' => $venda, 'emprestimo' => $emp, 'motivo' => $motivo, 'taxa' => $taxa, 'pedido' => round($base * $mult, 2), 'clube_id' => $cid];
        }
    }
    return [$sit, $caixa];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $equipeId = filter_var($_GET['equipe_id'] ?? null, FILTER_VALIDATE_INT);
    $ctx = $equipeId ? contextoEquipe($pdo, $equipeId, $usuarioId) : null;
    if (!$ctx) erro('Carreira não encontrada.', 404);
    $clubeId = filter_var($_GET['clube_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    [$sit, $caixa] = mapaNegocios($pdo, $ctx['numero'], $clubeId, divisoesClubes($pdo, $ctx['carreira_id'], $ctx['numero']));
    foreach ($sit as &$x) unset($x['pedido'], $x['clube_id']);
    unset($x);
    responder(['sucesso' => true, 'situacoes' => $sit, 'caixa' => (object) $caixa]);
}

exigirMetodo('POST');
$d = lerEntrada();
$equipeId = filter_var($d['equipe_id'] ?? null, FILTER_VALIDATE_INT);
$jogadorId = filter_var($d['jogador_id'] ?? null, FILTER_VALIDATE_INT);
$tipo = ($d['tipo'] ?? '') === 'EMPRESTIMO' ? 'EMPRESTIMO' : 'COMPRA';
if (!$equipeId || $equipeId <= 0 || !$jogadorId || $jogadorId <= 0) erro('Dados inválidos.');
$valor = round((float) ($d['valor'] ?? 0), 2);
if ($tipo === 'COMPRA' && (!is_finite($valor) || $valor <= 0)) erro('Informe um valor para a oferta.');
// DDL fora da transação (jogadores que entram por empréstimo e voltam ao fim da temporada)
$pdo->exec("CREATE TABLE IF NOT EXISTS `emprestimos_entrada` (
    `id` int(11) NOT NULL AUTO_INCREMENT, `equipe_id` int(11) NOT NULL, `jogador_id` int(11) NOT NULL,
    `elenco_id` int(11) NOT NULL, `ate_temporada` int(11) NOT NULL,
    PRIMARY KEY (`id`), UNIQUE KEY `uq_emp_entrada` (`equipe_id`,`jogador_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

try {
    $pdo->beginTransaction();
    $ctx = contextoEquipe($pdo, $equipeId, $usuarioId);
    if (!$ctx) { $pdo->rollBack(); erro('Carreira não encontrada.', 404); }
    $s = $pdo->prepare('SELECT id, saldo FROM equipes WHERE id = ? AND usuario_id = ? FOR UPDATE');
    $s->execute([$equipeId, $usuarioId]);
    $eq = $s->fetch();
    if (!$eq) { $pdo->rollBack(); erro('Equipe não encontrada.', 404); }

    $s = $pdo->prepare('SELECT id, nome, clube_id, preco_base, ativo FROM jogadores WHERE id = ? FOR UPDATE');
    $s->execute([$jogadorId]);
    $j = $s->fetch();
    if (!$j || (int) $j['ativo'] !== 1) { $pdo->rollBack(); erro('Jogador indisponível.', 404); }

    [$mapa] = mapaNegocios($pdo, $ctx['numero'], (int) $j['clube_id'], divisoesClubes($pdo, $ctx['carreira_id'], $ctx['numero']));
    $n = $mapa[$jogadorId] ?? null;
    if (!$n || (!$n['venda'] && !$n['emprestimo'])) { $pdo->rollBack(); erro('Esse jogador não é negociável (' . ($n['motivo'] ?? 'indisponível') . ').', 409); }
    if ($tipo === 'COMPRA' && !$n['venda']) { $pdo->rollBack(); erro('O clube só aceita emprestar esse jogador.', 409); }
    if ($tipo === 'EMPRESTIMO' && !$n['emprestimo']) { $pdo->rollBack(); erro('O clube não empresta esse jogador.', 409); }

    $s = $pdo->prepare('SELECT id, ativo FROM elenco WHERE equipe_id = ? AND jogador_id = ? FOR UPDATE');
    $s->execute([$equipeId, $jogadorId]);
    $ant = $s->fetch();
    $s = $pdo->prepare('SELECT 1 FROM emprestimos WHERE equipe_id = ? AND jogador_id = ?');
    $s->execute([$equipeId, $jogadorId]);
    if ($s->fetch()) { $pdo->rollBack(); erro('Esse jogador está emprestado. Chame-o de volta em Elenco.', 409); }
    if ($ant && (int) $ant['ativo'] === 1) { $pdo->rollBack(); erro('Esse jogador já pertence ao elenco.', 409); }

    if ($tipo === 'COMPRA') {
        $custo = $valor;
        if ((float) $eq['saldo'] < $custo) { $pdo->rollBack(); erro('Saldo insuficiente para essa oferta.', 400); }
        if ($custo < $n['pedido']) {
            $pdo->rollBack();
            $perto = $custo >= $n['pedido'] * 0.8;
            responder(['sucesso' => true, 'aceita' => false, 'contraproposta' => $perto ? $n['pedido'] : null,
                'mensagem' => $perto ? 'O clube recusou, mas aceita negociar por ' . $brl($n['pedido']) . '.' : 'Oferta muito baixa. O clube recusou.']);
        }
        $paga = $custo;
    } else {
        $custo = $n['taxa'];
        if ((float) $eq['saldo'] < $custo) { $pdo->rollBack(); erro('Saldo insuficiente para a taxa de empréstimo (' . $brl($custo) . ').', 400); }
        $paga = 0.0; // no fim da temporada ele volta; vendê-lo não devolve nada
    }

    $pdo->prepare('UPDATE equipes SET saldo = saldo - ? WHERE id = ?')->execute([$custo, $equipeId]);
    if ($ant) {
        $eid = (int) $ant['id'];
        $pdo->prepare('UPDATE elenco SET preco_compra = ?, ativo = 1, contratado_em = CURRENT_TIMESTAMP WHERE id = ?')->execute([$paga, $eid]);
    } else {
        $pdo->prepare('INSERT INTO elenco (equipe_id, jogador_id, preco_compra, ativo) VALUES (?, ?, ?, 1)')->execute([$equipeId, $jogadorId, $paga]);
        $eid = (int) $pdo->lastInsertId();
    }
    if ($tipo === 'EMPRESTIMO') {
        $pdo->prepare('DELETE FROM emprestimos_entrada WHERE equipe_id = ? AND jogador_id = ?')->execute([$equipeId, $jogadorId]);
        $pdo->prepare('INSERT INTO emprestimos_entrada (equipe_id, jogador_id, elenco_id, ate_temporada) VALUES (?, ?, ?, ?)')->execute([$equipeId, $jogadorId, $eid, $ctx['numero']]);
    }
    $pdo->commit();
    responder(['sucesso' => true, 'aceita' => true, 'mensagem' => $tipo === 'COMPRA'
        ? $j['nome'] . ' contratado por ' . $brl($custo) . '!'
        : $j['nome'] . ' chegou por empréstimo (taxa ' . $brl($custo) . ') até o fim da temporada.'], 201);
} catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
