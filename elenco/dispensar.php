
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();

$dados = lerEntrada();

$equipeId = filter_var(
    $dados['equipe_id'] ?? null,
    FILTER_VALIDATE_INT
);

$jogadorId = filter_var(
    $dados['jogador_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$equipeId || $equipeId <= 0) {
    erro('ID da equipe inválido.');
}

if (!$jogadorId || $jogadorId <= 0) {
    erro('ID do jogador inválido.');
}

require_once __DIR__ . '/../db.php';

try {

    $pdo->beginTransaction();

    // Verifica e bloqueia a equipe
    $stmt = $pdo->prepare("
        SELECT id
        FROM equipes
        WHERE id = ?
          AND usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$equipeId, $usuarioId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        erro('Equipe não encontrada.', 404);
    }

    // Busca jogador ativo no elenco
    $stmt = $pdo->prepare("
        SELECT id
        FROM elenco
        WHERE equipe_id = ?
          AND jogador_id = ?
          AND ativo = 1
        FOR UPDATE
    ");

    $stmt->execute([$equipeId, $jogadorId]);

    $contratacao = $stmt->fetch();

    if (!$contratacao) {
        $pdo->rollBack();
        erro('Jogador não encontrado no elenco.', 404);
    }

    // Dispensa sem devolver dinheiro
    $stmt = $pdo->prepare("
        UPDATE elenco
        SET ativo = 0
        WHERE id = ?
    ");

    $stmt->execute([$contratacao['id']]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Jogador dispensado com sucesso!',
        'jogador_id' => (int) $jogadorId
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
