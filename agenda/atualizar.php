
<?php

require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/conflitos.php';

exigirMetodo('PUT');

$usuarioId = exigirLogin();
$dados = lerEntrada();

$id = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
$temporadaId = filter_var($dados['temporada_id'] ?? null, FILTER_VALIDATE_INT);
$rodada = filter_var($dados['rodada'] ?? null, FILTER_VALIDATE_INT);
$clubeCasaId = filter_var($dados['clube_casa_id'] ?? null, FILTER_VALIDATE_INT);
$clubeForaId = filter_var($dados['clube_fora_id'] ?? null, FILTER_VALIDATE_INT);

$dataHora = trim((string) ($dados['data_hora'] ?? ''));
$local = trim((string) ($dados['local_partida'] ?? ''));

if (
    !$id || $id <= 0 ||
    !$temporadaId || $temporadaId <= 0 ||
    !$rodada || $rodada < 1 ||
    !$clubeCasaId || $clubeCasaId <= 0 ||
    !$clubeForaId || $clubeForaId <= 0
) {
    erro('Dados inválidos.');
}

if ($clubeCasaId === $clubeForaId) {
    erro('Os clubes devem ser diferentes.');
}

$dataHora = str_replace('T', ' ', $dataHora);

if (strlen($dataHora) === 16) {
    $dataHora .= ':00';
}

$dataValidada = DateTime::createFromFormat('!Y-m-d H:i:s', $dataHora);

if (
    !$dataValidada ||
    $dataValidada->format('Y-m-d H:i:s') !== $dataHora
) {
    erro('Data e horário inválidos.');
}

if (mb_strlen($local, 'UTF-8') > 150) {
    erro('O local deve ter no máximo 150 caracteres.');
}

require_once __DIR__ . '/../db.php';

try {

    $pdo->beginTransaction();

    // Bloqueia a partida e verifica sua propriedade.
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
            'Somente partidas agendadas podem ser alteradas.',
            409
        );
    }

    // Verifica a nova temporada.
    $stmt = $pdo->prepare("
        SELECT t.id
        FROM temporadas t
        INNER JOIN carreiras c ON c.id = t.carreira_id
        WHERE t.id = ?
          AND c.usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$temporadaId, $usuarioId]);

    if (!$stmt->fetch()) {
        throw new AgendaException('Temporada não encontrada.', 404);
    }

    // Verifica os clubes e possíveis conflitos.
    bloquearEVerificarConflito(
        $pdo,
        $clubeCasaId,
        $clubeForaId,
        $dataHora,
        $id
    );

    $stmt = $pdo->prepare("
        UPDATE calendario
        SET temporada_id = ?,
            rodada = ?,
            clube_casa_id = ?,
            clube_fora_id = ?,
            data_hora = ?,
            local_partida = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $temporadaId,
        $rodada,
        $clubeCasaId,
        $clubeForaId,
        $dataHora,
        $local !== '' ? $local : null,
        $id
    ]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida atualizada com sucesso!'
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
