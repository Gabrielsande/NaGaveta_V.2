<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/sim.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$temporadaId = filter_var($d['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.');
require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();
    $car = carreiraDaTemporada($pdo, $temporadaId, $usuarioId);
    if (!$car) { $pdo->rollBack(); erro('Temporada não encontrada.', 404); }

    $s = $pdo->prepare("SELECT id, status FROM copas WHERE temporada_id = ? LIMIT 1 FOR UPDATE");
    $s->execute([$temporadaId]);
    $copa = $s->fetch();
    if (!$copa) { $pdo->rollBack(); erro('Copa não encontrada.', 404); }
    if ($copa['status'] === 'FINALIZADA') { $pdo->rollBack(); erro('A copa já foi finalizada.', 409); }
    $copaId = (int) $copa['id'];

    $s = $pdo->prepare("SELECT fase FROM copa_confrontos WHERE copa_id = ? AND status = 'AGENDADO'
                        ORDER BY FIELD(fase, 'PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL') LIMIT 1");
    $s->execute([$copaId]);
    $fase = $s->fetchColumn();
    if (!$fase) { $pdo->rollBack(); erro('Não há confrontos para simular.', 409); }

    $s = $pdo->prepare("SELECT id, clube_casa_id, clube_fora_id FROM copa_confrontos
                        WHERE copa_id = ? AND fase = ? AND status = 'AGENDADO' ORDER BY jogo FOR UPDATE");
    $s->execute([$copaId, $fase]);
    $up = $pdo->prepare("UPDATE copa_confrontos SET gols_casa = ?, gols_fora = ?, penaltis_casa = ?, penaltis_fora = ?, vencedor_id = ?, status = 'FINALIZADO' WHERE id = ?");
    foreach ($s->fetchAll() as $c) {
        $fc = forcaClube($pdo, (int) $c['clube_casa_id'], (int) $car['clube_id'], (int) $car['equipe_id']);
        $ff = forcaClube($pdo, (int) $c['clube_fora_id'], (int) $car['clube_id'], (int) $car['equipe_id']);
        [$gc, $gf] = placar($fc, $ff,
            taticaClube($pdo, (int) $c['clube_casa_id'], (int) $car['clube_id'], (int) $car['equipe_id']),
            taticaClube($pdo, (int) $c['clube_fora_id'], (int) $car['clube_id'], (int) $car['equipe_id']));
        $pc = $pf = null;
        if ($gc === $gf) { [$pc, $pf] = penaltis(); $venc = $pc > $pf ? $c['clube_casa_id'] : $c['clube_fora_id']; }
        else $venc = $gc > $gf ? $c['clube_casa_id'] : $c['clube_fora_id'];
        $up->execute([$gc, $gf, $pc, $pf, (int) $venc, $c['id']]);
    }

    // Avança os vencedores para a próxima fase
    $s = $pdo->prepare("SELECT vencedor_id FROM copa_confrontos WHERE copa_id = ? AND fase = ? ORDER BY jogo");
    $s->execute([$copaId, $fase]);
    $venc = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
    if ($fase === 'FINAL') {
        $pdo->prepare("UPDATE copas SET status = 'FINALIZADA', campeao_id = ? WHERE id = ?")->execute([$venc[0], $copaId]);
    } else {
        $ordem = ['PRIMEIRA', 'OITAVAS', 'QUARTAS', 'SEMIFINAL', 'FINAL'];
        $s = $pdo->prepare("SELECT COUNT(*) FROM copa_participantes WHERE copa_id = ?");
        $s->execute([$copaId]);
        $formato12 = (int) $s->fetchColumn() === 12 && $fase === 'PRIMEIRA';
        $prox = $formato12 ? 'QUARTAS' : $ordem[array_search($fase, $ordem) + 1];
        $ins = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, ?, ?, ?, ?)");
        if ($formato12) {
            $s = $pdo->prepare("SELECT clube_id FROM copa_participantes WHERE copa_id = ? AND isento_primeira = 1 ORDER BY id");
            $s->execute([$copaId]);
            $diretos = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
            foreach ($venc as $i => $vencedor) if (isset($diretos[$i])) $ins->execute([$copaId, $prox, $i + 1, $vencedor, $diretos[$i]]);
        } else {
            for ($i = 0; $i + 1 < count($venc); $i += 2) $ins->execute([$copaId, $prox, intdiv($i, 2) + 1, $venc[$i], $venc[$i + 1]]);
        }
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
responder(['sucesso' => true, 'mensagem' => "Fase $fase simulada.", 'fase' => $fase]);
