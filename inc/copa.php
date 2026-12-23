<?php
// Copa do Brasil jogável: cada fase vira rodada de uma "temporada da copa" (numero negativo) da mesma carreira,
// então as partidas são jogadas ao vivo igual ao Brasileirão. Fases sem o seu clube são decididas automaticamente.
require_once __DIR__ . '/sim.php';

const COPA_FASES = ['PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL'];
const COPA_NOMES = ['PRIMEIRA' => '16 avos de final', 'OITAVAS' => 'Oitavas de final', 'QUARTAS' => 'Quartas de final', 'SEMIFINAL' => 'Semifinal', 'FINAL' => 'Final'];

// Ida usa a rodada 1..4 (a final, jogo único, é a 5); a volta usa a rodada da ida + COPA_VOLTA.
const COPA_VOLTA = 10;

/** Nome da fase a partir da rodada do calendário, com (ida)/(volta). */
function copaNomeRodada(int $rodada): string {
    $volta = $rodada > COPA_VOLTA;
    $fase = COPA_FASES[($volta ? $rodada - COPA_VOLTA : $rodada) - 1];
    return COPA_NOMES[$fase] . ($fase === 'FINAL' ? '' : ($volta ? ' (volta)' : ' (ida)'));
}

/** Datas dos 9 jogos: 8 de ida e volta da metade ao fim do Brasileirão (quartas-feiras)
 *  e a final no domingo seguinte à semana de encerramento da liga. */
function copaDatas(PDO $pdo, int $tempLigaId): array {
    $s = $pdo->prepare("SELECT MIN(data_hora) FROM calendario WHERE temporada_id = ? GROUP BY rodada ORDER BY rodada");
    $s->execute([$tempLigaId]);
    $rod = $s->fetchAll(PDO::FETCH_COLUMN) ?: [date('Y-m-d H:i:s')];
    $n = count($rod);
    $ini = max(0, min(intdiv($n, 2), $n - 8));
    $datas = [];
    for ($k = 0; $k < 8; $k++) {
        $i = $ini + (int) round($k * ($n - 1 - $ini) / 7);
        $datas[] = (new DateTime($rod[$i]))->modify('-3 days')->format('Y-m-d') . ' 21:30:00';
    }
    $datas[] = (new DateTime($rod[$n - 1]))->modify('+8 days')->format('Y-m-d') . ' 16:00:00';
    return $datas;
}

/** null se a copa já começou; senão, a data do primeiro jogo (o sorteio ainda não aconteceu). */
function copaAguardando(PDO $pdo, int $tempLigaId, int $carreiraId): ?string {
    $inicio = copaDatas($pdo, $tempLigaId)[0];
    $s = $pdo->prepare("SELECT MIN(data_hora) FROM calendario WHERE temporada_id = ? AND status <> 'FINALIZADA'");
    $s->execute([$tempLigaId]);
    $prox = $s->fetchColumn();
    if (!$prox || $inicio <= $prox) return null;
    $s = $pdo->prepare("SELECT COUNT(*) FROM calendario WHERE temporada_id = ? AND status = 'FINALIZADA'");
    $s->execute([copaTemporada($pdo, $carreiraId, $tempLigaId)]);
    return (int) $s->fetchColumn() > 0 ? null : $inicio;
}

/** Confrontos pendentes com todos os jogos já disputados, com o placar agregado (casa = mandante da ida). */
function copaDecididos(PDO $pdo, int $tc, int $copaId): array {
    $rod = "FIELD(cc.fase, 'PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL')";
    $s = $pdo->prepare("SELECT cc.id, cc.fase, cc.clube_casa_id, cc.clube_fora_id,
            i.gols_casa + COALESCE(v.gols_fora, 0) AS gols_casa,
            i.gols_fora + COALESCE(v.gols_casa, 0) AS gols_fora
        FROM copa_confrontos cc
        INNER JOIN calendario i ON i.temporada_id = ? AND i.rodada = $rod
            AND i.clube_casa_id = cc.clube_casa_id AND i.clube_fora_id = cc.clube_fora_id
            AND i.status = 'FINALIZADA' AND i.gols_casa IS NOT NULL AND i.gols_fora IS NOT NULL
        LEFT JOIN calendario v ON v.temporada_id = i.temporada_id AND v.rodada = $rod + 10
            AND v.clube_casa_id = cc.clube_fora_id AND v.clube_fora_id = cc.clube_casa_id
            AND v.status = 'FINALIZADA' AND v.gols_casa IS NOT NULL AND v.gols_fora IS NOT NULL
        WHERE cc.copa_id = ? AND cc.status = 'AGENDADO' AND (cc.fase = 'FINAL' OR v.id IS NOT NULL)");
    $s->execute([$tc, $copaId]);
    return $s->fetchAll();
}

/** Sorteia a copa com todos os clubes (32 = começa nos 16 avos). */
function copaSortear(PDO $pdo, int $tempLigaId): int {
    $ids = array_map('intval', $pdo->query("SELECT id FROM clubes ORDER BY id")->fetchAll(PDO::FETCH_COLUMN));
    shuffle($ids);
    $ids = array_slice($ids, 0, 32);
    $quantidade = count($ids);
    if ($quantidade < 2) throw new RuntimeException('São necessários pelo menos dois clubes para sortear a Copa do Brasil.');

    // O banco atual do Na Gaveta possui 12 clubes: quatro recebem vaga direta
    // nas quartas e os outros oito disputam quatro confrontos preliminares.
    $formato12 = $quantidade === 12;
    if ($formato12) {
        $isentos = array_slice($ids, 0, 4);
        $disputam = array_slice($ids, 4);
        $fase = 'PRIMEIRA';
    } else {
        $total = 2;
        while ($total * 2 <= min(32, $quantidade)) $total *= 2;
        $ids = array_slice($ids, 0, $total);
        $isentos = [];
        $disputam = $ids;
        $fase = COPA_FASES[count(COPA_FASES) - (int) round(log($total, 2))];
    }

    $pdo->prepare("INSERT INTO copas (temporada_id, status) VALUES (?, 'EM_ANDAMENTO')")->execute([$tempLigaId]);
    $copaId = (int) $pdo->lastInsertId();
    $pp = $pdo->prepare("INSERT INTO copa_participantes (copa_id, clube_id, isento_primeira) VALUES (?, ?, ?)");
    foreach ($isentos as $c) $pp->execute([$copaId, $c, 1]);
    foreach ($disputam as $c) $pp->execute([$copaId, $c, 0]);
    $cc = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, ?, ?, ?, ?)");
    for ($j = 0; $j < count($disputam) / 2; $j++) $cc->execute([$copaId, $fase, $j + 1, $disputam[$j * 2], $disputam[$j * 2 + 1]]);
    return $copaId;
}

/** Id da temporada que guarda as partidas da copa (numero = -numero da liga). Cria se não existir. */
function copaTemporada(PDO $pdo, int $carreiraId, int $tempLigaId): int {
    $s = $pdo->prepare("SELECT numero, ano FROM temporadas WHERE id = ?");
    $s->execute([$tempLigaId]);
    $t = $s->fetch();
    $num = -((int) $t['numero']);
    $s = $pdo->prepare("SELECT id FROM temporadas WHERE carreira_id = ? AND numero = ? LIMIT 1");
    $s->execute([$carreiraId, $num]);
    $id = $s->fetchColumn();
    if ($id) return (int) $id;
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, ?, ?, 'EM_ANDAMENTO')")
        ->execute([$carreiraId, $num, (int) $t['ano']]);
    return (int) $pdo->lastInsertId();
}

/**
 * Atualiza a copa: resolve confrontos já jogados, abre a próxima fase, cria as partidas na agenda
 * e simula sozinho as fases em que o seu clube não está (ou tudo, se $tudo = true).
 * Deve rodar dentro de uma transação.
 */
function copaSincronizar(PDO $pdo, int $tempLigaId, int $carreiraId, int $meuClube, int $equipeId, bool $tudo = false): void {
    $s = $pdo->prepare("SELECT id, status FROM copas WHERE temporada_id = ? LIMIT 1 FOR UPDATE");
    $s->execute([$tempLigaId]);
    $copa = $s->fetch();
    if (!$copa || $copa['status'] === 'FINALIZADA') return;
    $copaId = (int) $copa['id'];
    $tc = copaTemporada($pdo, $carreiraId, $tempLigaId);

    $datas = copaDatas($pdo, $tempLigaId);
    // data atual do jogo: jogos da copa sem você só acontecem até aqui
    $s = $pdo->prepare("SELECT IF(SUM(status <> 'FINALIZADA') = 0, '9999-12-31', MAX(IF(status = 'FINALIZADA', data_hora, NULL)))
        FROM calendario WHERE temporada_id = ?");
    $s->execute([$tempLigaId]);
    $hoje = $tudo ? '9999-12-31' : ($s->fetchColumn() ?: '1000-01-01');
    // depois que você joga, os outros jogos da mesma data também acontecem (e o próximo adversário aparece)
    $s = $pdo->prepare("SELECT MAX(data_hora) FROM calendario WHERE temporada_id = ? AND status = 'FINALIZADA'
        AND (clube_casa_id = ? OR clube_fora_id = ?)");
    $s->execute([$tc, $meuClube, $meuClube]);
    $hoje = max($hoje, (string) $s->fetchColumn());

    $forca = [];
    $f = function (int $id) use (&$forca, $pdo, $meuClube, $equipeId) {
        if (!isset($forca[$id])) $forca[$id] = forcaClube($pdo, $id, $meuClube, $equipeId);
        return $forca[$id];
    };
    $t = fn(int $id) => taticaClube($pdo, $id, $meuClube, $equipeId);
    $rod = "FIELD(cc.fase, 'PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL')";

    for ($volta = 0; $volta < 12; $volta++) {
        // 1) resolve confrontos com ida e volta (ou final) já jogadas; agregado empatado vai para os pênaltis
        $up = $pdo->prepare("UPDATE copa_confrontos SET gols_casa = ?, gols_fora = ?, penaltis_casa = ?, penaltis_fora = ?, vencedor_id = ?, status = 'FINALIZADO' WHERE id = ?");
        foreach (copaDecididos($pdo, $tc, $copaId) as $c) {
            $gc = (int) $c['gols_casa']; $gf = (int) $c['gols_fora']; $pc = $pf = null;
            // pênaltis do seu time: ficam pendentes para você disputar (copa/penaltis.php)
            if ($gc === $gf && !$tudo && in_array($meuClube, [(int) $c['clube_casa_id'], (int) $c['clube_fora_id']], true)) continue;
            if ($gc === $gf) { [$pc, $pf] = penaltis(); $v = $pc > $pf ? $c['clube_casa_id'] : $c['clube_fora_id']; }
            else $v = $gc > $gf ? $c['clube_casa_id'] : $c['clube_fora_id'];
            $up->execute([$gc, $gf, $pc, $pf, (int) $v, $c['id']]);
        }

        // 2) fase concluída: abre a próxima (ou define o campeão)
        foreach (COPA_FASES as $i => $fase) {
            $s = $pdo->prepare("SELECT COUNT(*) AS n, SUM(status = 'FINALIZADO') AS ok FROM copa_confrontos WHERE copa_id = ? AND fase = ?");
            $s->execute([$copaId, $fase]);
            $r = $s->fetch();
            if ((int) $r['n'] === 0 || (int) $r['n'] !== (int) $r['ok']) continue;
            $s = $pdo->prepare("SELECT vencedor_id FROM copa_confrontos WHERE copa_id = ? AND fase = ? ORDER BY jogo");
            $s->execute([$copaId, $fase]);
            $venc = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
            if ($fase === 'FINAL') {
                $pdo->prepare("UPDATE copas SET status = 'FINALIZADA', campeao_id = ? WHERE id = ?")->execute([$venc[0], $copaId]);
                return;
            }
            $s = $pdo->prepare("SELECT COUNT(*) FROM copa_participantes WHERE copa_id = ?");
            $s->execute([$copaId]);
            $participantes = (int) $s->fetchColumn();
            $formato12 = $participantes === 12 && $fase === 'PRIMEIRA';
            $prox = $formato12 ? 'QUARTAS' : COPA_FASES[$i + 1];
            $s = $pdo->prepare("SELECT COUNT(*) FROM copa_confrontos WHERE copa_id = ? AND fase = ?");
            $s->execute([$copaId, $prox]);
            if ((int) $s->fetchColumn() === 0) {
                $ins = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, ?, ?, ?, ?)");
                if ($formato12) {
                    $s = $pdo->prepare("SELECT clube_id FROM copa_participantes WHERE copa_id = ? AND isento_primeira = 1 ORDER BY id");
                    $s->execute([$copaId]);
                    $diretos = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
                    foreach ($venc as $k => $vencedor) {
                        if (!isset($diretos[$k])) continue;
                        $ins->execute([$copaId, $prox, $k + 1, $vencedor, $diretos[$k]]);
                    }
                } else {
                    for ($k = 0; $k + 1 < count($venc); $k += 2) $ins->execute([$copaId, $prox, intdiv($k, 2) + 1, $venc[$k], $venc[$k + 1]]);
                }
            }
        }

        // 3) cria na agenda os jogos que faltam (ida e volta; a final é jogo único)
        $s = $pdo->prepare("SELECT cc.fase, cc.clube_casa_id, cc.clube_fora_id, a.nome AS casa, b.nome AS fora
            FROM copa_confrontos cc
            INNER JOIN clubes a ON a.id = cc.clube_casa_id INNER JOIN clubes b ON b.id = cc.clube_fora_id
            WHERE cc.copa_id = ? AND cc.status = 'AGENDADO' ORDER BY cc.jogo");
        $s->execute([$copaId]);
        $existe = $pdo->prepare("SELECT COUNT(*) FROM calendario WHERE temporada_id = ? AND rodada = ? AND clube_casa_id = ? AND clube_fora_id = ?");
        $ins = $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status)
            VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')");
        foreach ($s->fetchAll() as $c) {
            $i = array_search($c['fase'], COPA_FASES, true);
            $jogos = [[$i + 1, $c['clube_casa_id'], $c['clube_fora_id'], $c['casa'], 0]];
            if ($c['fase'] !== 'FINAL') $jogos[] = [$i + 1 + COPA_VOLTA, $c['clube_fora_id'], $c['clube_casa_id'], $c['fora'], 1];
            foreach ($jogos as [$rodada, $mandante, $visitante, $estadio, $semana]) {
                $existe->execute([$tc, $rodada, $mandante, $visitante]);
                $data = $datas[$i * 2 + $semana];
                if ((int) $existe->fetchColumn() > 0) {
                    // carreiras antigas: leva os jogos ainda não disputados para as novas datas
                    $pdo->prepare("UPDATE calendario SET data_hora = ? WHERE temporada_id = ? AND rodada = ? AND clube_casa_id = ? AND clube_fora_id = ? AND status = 'AGENDADA'")
                        ->execute([$data, $tc, $rodada, $mandante, $visitante]);
                    continue;
                }
                $ins->execute([$tc, $rodada, $mandante, $visitante, $data, 'Copa do Brasil · Estádio do ' . $estadio]);
            }
        }

        // 4) fase atual: se o seu clube não joga nela, decide automaticamente
        $s = $pdo->prepare("SELECT fase FROM copa_confrontos cc WHERE copa_id = ? AND status = 'AGENDADO' ORDER BY $rod LIMIT 1");
        $s->execute([$copaId]);
        $fase = $s->fetchColumn();
        if (!$fase) return;
        $s = $pdo->prepare("SELECT COUNT(*) FROM copa_confrontos WHERE copa_id = ? AND fase = ? AND status = 'AGENDADO'
            AND (clube_casa_id = ? OR clube_fora_id = ?)");
        $s->execute([$copaId, $fase, $meuClube, $meuClube]);
        if (!$tudo && (int) $s->fetchColumn() > 0) return; // aguardando você jogar
        $i = array_search($fase, COPA_FASES, true);
        $s = $pdo->prepare("SELECT id, clube_casa_id, clube_fora_id FROM calendario WHERE temporada_id = ? AND rodada IN (?, ?) AND status <> 'FINALIZADA' AND data_hora <= ? FOR UPDATE");
        $s->execute([$tc, $i + 1, $i + 1 + COPA_VOLTA, $hoje]);
        $upc = $pdo->prepare("UPDATE calendario SET gols_casa = ?, gols_fora = ?, status = 'FINALIZADA' WHERE id = ?");
        foreach ($s->fetchAll() as $p) {
            [$gc, $gf] = placar($f((int) $p['clube_casa_id']), $f((int) $p['clube_fora_id']), $t((int) $p['clube_casa_id']), $t((int) $p['clube_fora_id']));
            $upc->execute([$gc, $gf, $p['id']]);
        }
    }
}