
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('DELETE');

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
        SELECT ca.id, ca.status
        FROM calendario ca
        INNER JOIN temporadas t ON t.id = ca.temporada_id
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE ca.id = ?
          AND c.usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$id, $usuarioId]);

    $partida = $stmt->fetch();

    if (!$partida) {
        throw new AgendaException('Partida não encontrada.', 404);
    }

    if ($partida['status'] !== 'AGENDADA') {
        throw new AgendaException(
            'Somente partidas agendadas podem ser excluídas.',
            409
        );
    }

    $stmt = $pdo->prepare("
        DELETE FROM calendario
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida excluída com sucesso!'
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
