<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$clubeId = filter_var($d['clube_id'] ?? null, FILTER_VALIDATE_INT);
$nomeSave = trim((string) ($d['nome_save'] ?? ''));
if (!$clubeId || $clubeId <= 0) erro('Escolha um clube.');
if ($nomeSave === '') $nomeSave = 'Minha carreira';
if (mb_strlen($nomeSave, 'UTF-8') > 100) erro('O nome do save deve ter no máximo 100 caracteres.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/copa.php';

try {
    $pdo->beginTransaction();

    // Já existe uma carreira em andamento? Só cria outra se o usuário pediu "novo jogo"
    // (a carreira antiga é encerrada para que exista apenas uma ATIVA por usuário).
    $ativa = $pdo->prepare("SELECT COUNT(*) FROM carreiras WHERE usuario_id = ? AND status = 'ATIVA'");
    $ativa->execute([$usuarioId]);
    if ((int) $ativa->fetchColumn() > 0) {
        if (empty($d['novo_jogo'])) {
            $pdo->rollBack();
            erro('Você já tem uma carreira em andamento. Continue o jogo ou comece um novo.', 409);
        }
        $pdo->prepare("UPDATE carreiras SET status = 'FINALIZADA' WHERE usuario_id = ? AND status = 'ATIVA'")
            ->execute([$usuarioId]);
    }

    $clubes = $pdo->query("SELECT id, nome, divisao FROM clubes ORDER BY id")->fetchAll();
    $ids = array_map(fn($c) => (int) $c['id'], $clubes);
    $meu = null;
    foreach ($clubes as $c) if ((int) $c['id'] === $clubeId) $meu = $c;
    if (!$meu) { $pdo->rollBack(); erro('Clube não encontrado.', 404); }
    if (count($ids) < 8 || count($ids) % 2 !== 0) {
        $pdo->rollBack(); erro('É necessário um número par de clubes (mínimo 8).', 409);
    }

    // Equipe, carreira e temporada 1
    $pdo->prepare("INSERT INTO equipes (usuario_id, clube_id, nome, modo, saldo) VALUES (?, ?, ?, 'CARREIRA', ?)")
        ->execute([$usuarioId, $clubeId, $meu['nome'], $meu['divisao'] === 'B' ? 10000.00 : 20000.00]);
    $equipeId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO carreiras (usuario_id, equipe_id, clube_id, nome_save) VALUES (?, ?, ?, ?)")
        ->execute([$usuarioId, $equipeId, $clubeId, $nomeSave]);
    $carreiraId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, 1, ?, 'EM_ANDAMENTO')")
        ->execute([$carreiraId, (int) date('Y')]);
    $temporadaId = (int) $pdo->lastInsertId();

    // Elenco inicial = jogadores do clube escolhido
    $pdo->prepare("INSERT INTO elenco (equipe_id, jogador_id, preco_compra)
                   SELECT ?, id, preco_base FROM jogadores WHERE clube_id = ? AND ativo = 1")
        ->execute([$equipeId, $clubeId]);

    // Calendário: turno e returno (método do círculo)
    $divs = array_column($clubes, 'divisao', 'id');
    $liga = array_values(array_filter($ids, fn($x) => $divs[$x] === $divs[$clubeId]));
    $n = count($liga); $rod = [];
    $lista = $liga;
    for ($r = 0; $r < $n - 1; $r++) {
        $jogos = [];
        for ($i = 0; $i < $n / 2; $i++) {
            $a = $lista[$i]; $b = $lista[$n - 1 - $i];
            $jogos[] = ($r % 2 === 0) ? [$a, $b] : [$b, $a];
        }
        $rod[] = $jogos;
        $ult = array_pop($lista);
        array_splice($lista, 1, 0, [$ult]);
    }
    $returno = array_map(fn($j) => array_map(fn($p) => [$p[1], $p[0]], $j), $rod);
    $todas = array_merge($rod, $returno);
    $nomes = array_column($clubes, 'nome', 'id');
    $inicio = new DateTime('next saturday 16:00');
    $ins = $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status)
                          VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')");
    $horas = ['16:00', '18:30', '21:00'];
    foreach ($todas as $k => $jogos) {
        $dia = (clone $inicio)->modify('+' . (7 * $k) . ' days')->format('Y-m-d');
        foreach ($jogos as $i => [$casa, $fora]) {
            $ins->execute([$temporadaId, $k + 1, $casa, $fora, $dia . ' ' . $horas[$i % 3] . ':00', 'Estádio do ' . $nomes[$casa]]);
        }
    }

    // Copa do Brasil: todos os clubes das séries A e B
    $copaId = copaSortear($pdo, $temporadaId);

    copaSincronizar($pdo, $temporadaId, $carreiraId, $clubeId, $equipeId, false);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}

responder([
    'sucesso' => true,
    'mensagem' => 'Carreira criada com sucesso!',
    'carreira' => ['id' => $carreiraId, 'equipe_id' => $equipeId, 'clube_id' => $clubeId, 'temporada_id' => $temporadaId, 'copa_id' => $copaId]
], 201);
