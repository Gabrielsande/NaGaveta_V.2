<?php
// Divisão dos clubes por carreira: clubes.divisao é só o ponto de partida (e é comum a todos os usuários).
// Acesso e rebaixamento ficam em carreira_divisoes, uma "foto" por temporada.
require_once __DIR__ . '/sim.php';

/** DDL: chamar fora de transação. */
function garantirTabelaDivisoes(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `carreira_divisoes` (`carreira_id` int(11) NOT NULL, `temporada` int(11) NOT NULL, `clube_id` int(11) NOT NULL, `divisao` char(1) NOT NULL, PRIMARY KEY (`carreira_id`,`temporada`,`clube_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

/** [clube_id => 'A'|'B'] valendo naquela temporada da carreira. */
function divisoesClubes(PDO $pdo, int $carreiraId, int $numero): array {
    $divs = $pdo->query("SELECT id, divisao FROM clubes ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);
    $s = $pdo->prepare("SELECT clube_id, divisao FROM carreira_divisoes WHERE carreira_id = ? AND temporada =
        (SELECT MAX(temporada) FROM carreira_divisoes WHERE carreira_id = ? AND temporada <= ?)");
    $s->execute([$carreiraId, $carreiraId, $numero]);
    return array_replace($divs, $s->fetchAll(PDO::FETCH_KEY_PAIR));
}

/** Campeonato da divisão em que você não joga: placares com semente fixa, até a fração já disputada da sua liga. */
function ligaSimulada(PDO $pdo, int $temporadaId, array $lista, float $progresso): array {
    $n = count($lista);
    $turno = [];
    for ($k = 0; $k < $n - 1; $k++) {
        $jogos = [];
        for ($i = 0; $i < $n / 2; $i++) {
            $a = $lista[$i]; $b = $lista[$n - 1 - $i];
            $jogos[] = ($k % 2 === 0) ? [$a, $b] : [$b, $a];
        }
        $turno[] = $jogos;
        $ult = array_pop($lista);
        array_splice($lista, 1, 0, [$ult]);
    }
    $todas = array_merge($turno, array_map(fn($j) => array_map(fn($p) => [$p[1], $p[0]], $j), $turno));
    $feitas = (int) round(count($todas) * $progresso);

    $forca = [];
    $partidas = [];
    foreach ($todas as $k => $jogos) {
        foreach ($jogos as [$casa, $fora]) {
            $gc = $gf = null;
            if ($k < $feitas) {
                $forca[$casa] ??= forcaClube($pdo, $casa, 0, 0);
                $forca[$fora] ??= forcaClube($pdo, $fora, 0, 0);
                mt_srand(crc32("$temporadaId-$k-$casa-$fora"));
                [$gc, $gf] = placar($forca[$casa], $forca[$fora]);
            }
            $partidas[] = ['rodada' => $k + 1, 'clube_casa_id' => $casa, 'clube_fora_id' => $fora, 'gols_casa' => $gc, 'gols_fora' => $gf];
        }
    }
    mt_srand();
    return $partidas;
}

/** Ids na ordem da tabela: pontos, vitórias, saldo, gols pró, nome. */
function ordemTabela(array $partidas, array $nomes): array {
    $t = [];
    foreach ($partidas as $p) {
        foreach ([['clube_casa_id', 'gols_casa', 'gols_fora'], ['clube_fora_id', 'gols_fora', 'gols_casa']] as [$id, $pro, $contra]) {
            $c = (int) $p[$id];
            $t[$c] ??= ['id' => $c, 'P' => 0, 'V' => 0, 'SG' => 0, 'GP' => 0, 'nome' => $nomes[$c]];
            if ($p[$pro] === null || $p[$contra] === null) continue;
            $g = (int) $p[$pro]; $s = (int) $p[$contra];
            $t[$c]['P'] += $g > $s ? 3 : ($g === $s ? 1 : 0);
            $t[$c]['V'] += $g > $s ? 1 : 0;
            $t[$c]['SG'] += $g - $s;
            $t[$c]['GP'] += $g;
        }
    }
    usort($t, fn($a, $b) => [$b['P'], $b['V'], $b['SG'], $b['GP'], $a['nome']] <=> [$a['P'], $a['V'], $a['SG'], $a['GP'], $b['nome']]);
    return array_column($t, 'id');
}

/** 3º x 6º e 4º x 5º ($ids = 6 primeiros). Resultado fixo por temporada. */
function playoffsSerieB(PDO $pdo, array $car, int $temporadaId, array $ids): array {
    $jogo = function (int $a, int $b) use ($pdo, $car, $temporadaId) {
        mt_srand(crc32("playoff-B-$temporadaId-$a-$b"));
        [$gc, $gf] = placar(forcaClube($pdo, $a, (int) $car['clube_id'], (int) $car['equipe_id']), forcaClube($pdo, $b, (int) $car['clube_id'], (int) $car['equipe_id']));
        $pen = null; $venc = $a;
        if ($gc === $gf) { $pen = penaltis(); $venc = $pen[0] > $pen[1] ? $a : $b; }
        elseif ($gf > $gc) $venc = $b;
        return ['casa_id' => $a, 'fora_id' => $b, 'gols_casa' => $gc, 'gols_fora' => $gf, 'penaltis' => $pen, 'vencedor_id' => $venc];
    };
    $jogos = [$jogo($ids[2], $ids[5]), $jogo($ids[3], $ids[4])];
    mt_srand();
    return $jogos;
}

/** Fecha a temporada: 4 últimos da A caem; 1º, 2º e os 2 vencedores dos playoffs da B sobem. Devolve as novas divisões. */
function aplicarAcessoRebaixamento(PDO $pdo, array $car, int $temporadaId, int $numero): array {
    $carreiraId = (int) $car['carreira_id'];
    $divs = divisoesClubes($pdo, $carreiraId, $numero);
    $nomes = $pdo->query("SELECT id, nome FROM clubes")->fetchAll(PDO::FETCH_KEY_PAIR);
    $minha = $divs[(int) $car['clube_id']];

    $s = $pdo->prepare("SELECT clube_casa_id, clube_fora_id, gols_casa, gols_fora FROM calendario WHERE temporada_id = ? AND status = 'FINALIZADA'");
    $s->execute([$temporadaId]);
    $tabela = [$minha => ordemTabela($s->fetchAll(), $nomes)];
    $outra = $minha === 'A' ? 'B' : 'A';
    $ids = array_keys(array_filter($divs, fn($d) => $d === $outra));
    $tabela[$outra] = ordemTabela(ligaSimulada($pdo, $temporadaId, $ids, 1.0), $nomes);

    $novas = $divs;
    if (count($tabela['A']) >= 8 && count($tabela['B']) >= 8) {
        $sobem = array_merge(array_slice($tabela['B'], 0, 2),
            array_column(playoffsSerieB($pdo, $car, $temporadaId, array_slice($tabela['B'], 0, 6)), 'vencedor_id'));
        foreach (array_slice($tabela['A'], -4) as $id) $novas[$id] = 'B';
        foreach ($sobem as $id) $novas[$id] = 'A';
    }

    $ins = $pdo->prepare("REPLACE INTO carreira_divisoes (carreira_id, temporada, clube_id, divisao) VALUES (?, ?, ?, ?)");
    foreach ([$numero => $divs, $numero + 1 => $novas] as $t => $mapa)
        foreach ($mapa as $id => $d) $ins->execute([$carreiraId, $t, $id, $d]);
    return $novas;
}
