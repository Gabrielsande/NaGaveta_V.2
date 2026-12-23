<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/sim.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$temporadaId = filter_var($d['temporada_id'] ?? null, FILTER_VALIDATE_INT);
$advId = filter_var($d['adversario_id'] ?? null, FILTER_VALIDATE_INT);
$mando = ($d['mando'] ?? 'CASA') === 'FORA' ? 'FORA' : 'CASA';
$dataHora = str_replace('T', ' ', trim((string) ($d['data_hora'] ?? '')));
if (strlen($dataHora) === 16) $dataHora .= ':00';
if (!$temporadaId || $temporadaId <= 0 || !$advId || $advId <= 0) erro('Escolha o adversário.');
$dt = DateTime::createFromFormat('!Y-m-d H:i:s', $dataHora);
if (!$dt || $dt->format('Y-m-d H:i:s') !== $dataHora) erro('Data e horário inválidos.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/amistoso.php';

try {
    $pdo->beginTransaction();
    $car = carreiraDaTemporada($pdo, $temporadaId, $usuarioId);
    if (!$car) { $pdo->rollBack(); erro('Temporada não encontrada.', 404); }
    $meu = (int) $car['clube_id'];
    if ($advId === $meu) { $pdo->rollBack(); erro('Escolha outro clube como adversário.'); }

    $s = $pdo->prepare('SELECT nome FROM clubes WHERE id = ?'); $s->execute([$advId]);
    $advNome = $s->fetchColumn();
    if (!$advNome) { $pdo->rollBack(); erro('Clube não encontrado.', 404); }
    $s = $pdo->prepare('SELECT nome FROM clubes WHERE id = ?'); $s->execute([$meu]);
    $meuNome = $s->fetchColumn();

    $s = $pdo->prepare('SELECT saldo FROM equipes WHERE id = ? FOR UPDATE'); $s->execute([(int) $car['equipe_id']]);
    $saldo = (float) $s->fetchColumn();
    if ($saldo < AMISTOSO_VALOR) { $pdo->rollBack(); erro('Saldo insuficiente. O amistoso custa R$ ' . number_format(AMISTOSO_VALOR, 2, ',', '.') . '.', 409); }

    $t = temporadasDoAno($pdo, $temporadaId);
    [$min, $max] = amistosoLimites($pdo, $t, $meu);
    $dia = substr($dataHora, 0, 10);
    if (!$min || $dia < $min || $dia > $max) {
        $pdo->rollBack();
        erro('Escolha uma data entre ' . (new DateTime($min))->format('d/m/Y') . ' e ' . (new DateTime($max))->format('d/m/Y') . '.');
    }

    $todas = array_values(array_filter([$t['liga'], $t['copa'], $t['amistoso']]));
    $ph = implode(',', array_fill(0, count($todas), '?'));
    $s = $pdo->prepare("SELECT 1 FROM calendario WHERE temporada_id IN ($ph) AND DATE(data_hora) = ? AND (clube_casa_id = ? OR clube_fora_id = ?) LIMIT 1");
    $s->execute(array_merge($todas, [$dia, $meu, $meu]));
    if ($s->fetch()) { $pdo->rollBack(); erro('Seu time já tem jogo nesse dia.', 409); }

    // O outro clube decide: recusa se tiver jogo no dia (ou colado); senão a resposta é fixa para o mesmo clube e dia
    $ontem = (new DateTime($dia))->modify('-1 day')->format('Y-m-d');
    $amanha = (new DateTime($dia))->modify('+1 day')->format('Y-m-d');
    $s = $pdo->prepare("SELECT 1 FROM calendario WHERE temporada_id IN ($ph) AND DATE(data_hora) BETWEEN ? AND ? AND (clube_casa_id = ? OR clube_fora_id = ?) LIMIT 1");
    $s->execute(array_merge($todas, [$ontem, $amanha, $advId, $advId]));
    $ocupado = (bool) $s->fetch();
    $aceita = !$ocupado && (crc32($t['carreira_id'] . '|' . $advId . '|' . $dia) % 100) < 65;

    if (!$aceita) {
        $pdo->rollBack();
        responder(['sucesso' => true, 'aceito' => false, 'mensagem' => $ocupado
            ? "$advNome recusou: já tem compromisso perto dessa data. Nada foi cobrado."
            : "$advNome recusou o convite. Nada foi cobrado. Tente outra data."]);
    }

    $tid = amistosoTemporada($pdo, $t);
    $s = $pdo->prepare('SELECT COALESCE(MAX(rodada), 0) + 1 FROM calendario WHERE temporada_id = ?'); $s->execute([$tid]);
    $rodada = (int) $s->fetchColumn();
    [$casaId, $foraId, $casaNome] = $mando === 'CASA' ? [$meu, $advId, $meuNome] : [$advId, $meu, $advNome];
    $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status) VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')")
        ->execute([$tid, $rodada, $casaId, $foraId, $dataHora, 'Amistoso · Estádio do ' . $casaNome]);
    $partidaId = (int) $pdo->lastInsertId();
    $pdo->prepare('UPDATE equipes SET saldo = saldo - ? WHERE id = ?')->execute([AMISTOSO_VALOR, (int) $car['equipe_id']]);
    $pdo->commit();
    responder(['sucesso' => true, 'aceito' => true, 'partida_id' => $partidaId,
        'mensagem' => "$advNome aceitou o amistoso! R$ " . number_format(AMISTOSO_VALOR, 2, ',', '.') . ' debitados.'], 201);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}
