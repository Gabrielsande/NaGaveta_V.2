
<?php

require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();
$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    erro('ID da partida inválido.');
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

    if ($partida['status'] !== 'AGENDADA') {
        throw new AgendaException(
            'Somente partidas agendadas podem ser iniciadas.',
            409
        );
    }

    $stmt = $pdo->prepare("
        UPDATE calendario
        SET status = 'EM_ANDAMENTO'
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida iniciada com sucesso.',
        'partida' => [
            'id' => (int) $id,
            'status' => 'EM_ANDAMENTO'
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
