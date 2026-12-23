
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
require_once __DIR__ . '/../inc/elenco.php';

try {

    $pdo->beginTransaction();

    // Bloqueia a equipe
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

    // Bloqueia o jogador do elenco
    $stmt = $pdo->prepare("
        SELECT id, preco_compra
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

    $valorVenda = (float) $contratacao['preco_compra'];

    if (!is_finite($valorVenda) || $valorVenda < 0) {
        throw new RuntimeException('Valor de venda inválido no banco.');
    }

    // Devolve o dinheiro
    $stmt = $pdo->prepare("
        UPDATE equipes
        SET saldo = saldo + ?
        WHERE id = ?
          AND usuario_id = ?
    ");

    $stmt->execute([
        $valorVenda,
        $equipeId,
        $usuarioId
    ]);

    // Retira o jogador do elenco
    $stmt = $pdo->prepare("
        UPDATE elenco
        SET ativo = 0
        WHERE id = ?
    ");

    $stmt->execute([$contratacao['id']]);
    tirarDaEscalacao($pdo, (int) $equipeId, (int) $jogadorId);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Jogador vendido com sucesso!',
        'venda' => [
            'jogador_id' => (int) $jogadorId,
            'valor_recebido' => $valorVenda
        ]
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
