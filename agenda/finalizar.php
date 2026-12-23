
<?php

require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();
$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
$golsCasa = filter_var($dados['gols_casa'] ?? null, FILTER_VALIDATE_INT);
$golsFora = filter_var($dados['gols_fora'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    erro('ID da partida inválido.');
}

if (
    $golsCasa === false || $golsCasa === null || $golsCasa < 0 ||
    $golsFora === false || $golsFora === null || $golsFora < 0
) {
    erro('Informe um placar válido.');
}

require_once __DIR__ . '/../db.php';

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT c.id, c.status
        FROM calendario c
        INNER JOIN temporadas t ON t.id = c.temporada_id
        INNER JOIN carreiras ca ON ca.id = t.carreira_id
        WHERE c.id = ?
          AND ca.usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$id, $usuarioId]);

    $partida = $stmt->fetch();

    if (!$partida) {
        throw new AgendaException('Partida não encontrada.', 404);
    }

    if ($partida['status'] !== 'EM_ANDAMENTO') {
        throw new AgendaException(
            'Somente partidas em andamento podem ser finalizadas.',
            409
        );
    }

    $stmt = $pdo->prepare("
        UPDATE calendario
        SET gols_casa = ?,
            gols_fora = ?,
            status = 'FINALIZADA'
        WHERE id = ?
    ");

    $stmt->execute([
        $golsCasa,
        $golsFora,
        $id
    ]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida finalizada com sucesso.',
        'partida' => [
            'id' => (int) $id,
            'gols_casa' => $golsCasa,
            'gols_fora' => $golsFora,
            'status' => 'FINALIZADA'
        ]
    ]);

} catch (AgendaException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    erro($e->getMessage(), $e->httpStatus);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
