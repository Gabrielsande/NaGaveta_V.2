<?php
// Depois de pedir demissão: GET diz se há troca pendente; POST entra em outro clube, na MESMA temporada (o tempo continua).
require_once __DIR__ . '/../resposta.php';
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/divisao.php';
garantirTabelaDivisoes($pdo);

const SALDO_INICIAL = 20000.00;
const SALDO_INICIAL_B = 10000.00; // Série B começa com menos verba

function trocaPendente(PDO $pdo, int $usuarioId): ?array {
    $a = $pdo->prepare("SELECT COUNT(*) FROM carreiras WHERE usuario_id = ? AND status = 'ATIVA'");
    $a->execute([$usuarioId]);
    if ((int) $a->fetchColumn() > 0) return null;
    $s = $pdo->prepare("SELECT c.id, c.clube_id, c.nome_save, c.temporada_atual, cl.nome AS clube, t.numero, t.ano, t.status AS tstatus
        FROM carreiras c
        INNER JOIN clubes cl ON cl.id = c.clube_id
        INNER JOIN temporadas t ON t.carreira_id = c.id
        WHERE c.usuario_id = ? AND c.status = 'FINALIZADA'
        ORDER BY c.id DESC, t.numero DESC LIMIT 1");
    $s->execute([$usuarioId]);
    $r = $s->fetch();
    return ($r && $r['tstatus'] !== 'FINALIZADA') ? $r : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $p = trocaPendente($pdo, $usuarioId);
    responder(['sucesso' => true, 'troca' => $p ? [
        'clube_id' => (int) $p['clube_id'], 'clube' => $p['clube'], 'divisao' => divisoesClubes($pdo, (int) $p['id'], (int) $p['numero'])[(int) $p['clube_id']], 'nome_save' => $p['nome_save'],
        'numero' => (int) $p['numero'], 'ano' => (int) $p['ano'],
    ] : null]);
}

exigirMetodo('POST');
$d = lerEntrada();
$clubeId = filter_var($d['clube_id'] ?? null, FILTER_VALIDATE_INT);
if (!$clubeId || $clubeId <= 0) erro('Escolha um clube.');

try {
    $pdo->beginTransaction();
    $p = trocaPendente($pdo, $usuarioId);
    if (!$p) { $pdo->rollBack(); erro('Não há troca de clube pendente.', 409); }
    if ((int) $p['clube_id'] === $clubeId) { $pdo->rollBack(); erro('Escolha um clube diferente do que você deixou.', 409); }
    $divs = divisoesClubes($pdo, (int) $p['id'], (int) $p['numero']);
    $s = $pdo->prepare("SELECT id, nome FROM clubes WHERE id = ?");
    $s->execute([$clubeId]);
    $novo = $s->fetch();
    if (!$novo || $divs[$clubeId] !== $divs[(int) $p['clube_id']]) { $pdo->rollBack(); erro('Escolha um clube da mesma série.', 409); }

    $pdo->prepare("INSERT INTO equipes (usuario_id, clube_id, nome, modo, saldo) VALUES (?, ?, ?, 'CARREIRA', ?)")
        ->execute([$usuarioId, $clubeId, $novo['nome'], $divs[$clubeId] === 'B' ? SALDO_INICIAL_B : SALDO_INICIAL]);
    $equipeId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO carreiras (usuario_id, equipe_id, clube_id, nome_save, temporada_atual) VALUES (?, ?, ?, ?, ?)")
        ->execute([$usuarioId, $equipeId, $clubeId, $p['nome_save'], (int) $p['temporada_atual']]);
    $carreiraId = (int) $pdo->lastInsertId();

    // as temporadas (com o calendário e os resultados) passam para a nova carreira: o tempo continua
    $pdo->prepare("UPDATE temporadas SET carreira_id = ? WHERE carreira_id = ?")->execute([$carreiraId, $p['id']]);
    $pdo->prepare("UPDATE carreira_divisoes SET carreira_id = ? WHERE carreira_id = ?")->execute([$carreiraId, $p['id']]);

    $pdo->prepare("INSERT INTO elenco (equipe_id, jogador_id, preco_compra)
                   SELECT ?, id, preco_base FROM jogadores WHERE clube_id = ? AND ativo = 1")
        ->execute([$equipeId, $clubeId]);

    // diretoria nova não comenta jogos anteriores à chegada (linhas ocultas, título vazio)
    try {
        $pdo->prepare("INSERT IGNORE INTO diretoria_clube (carreira_id) VALUES (?)")->execute([$carreiraId]);
        $pdo->prepare("INSERT IGNORE INTO diretoria_msgs (carreira_id, ref, remetente, titulo, texto, tom, lida)
            SELECT ?, CONCAT('jogo:', ca.id), 'presidente', '', '', 'neutro', 1
            FROM calendario ca INNER JOIN temporadas t ON t.id = ca.temporada_id
            WHERE t.carreira_id = ? AND ca.status = 'FINALIZADA' AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)")
            ->execute([$carreiraId, $carreiraId, $clubeId, $clubeId]);
    } catch (Throwable $e) { /* tabelas da diretoria ainda não existem: sem problema */ }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[trocar_clube] ' . $e->getMessage());
    erro('Erro ao trocar de clube.', 500);
}

responder(['sucesso' => true, 'mensagem' => 'Você assumiu o ' . $novo['nome'] . '.', 'carreira' => ['id' => $carreiraId, 'equipe_id' => $equipeId, 'clube_id' => $clubeId]], 201);