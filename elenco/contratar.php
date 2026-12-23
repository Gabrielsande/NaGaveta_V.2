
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

    // Bloqueia a equipe
    $stmt = $pdo->prepare("
        SELECT id, saldo
        FROM equipes
        WHERE id = ?
          AND usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$equipeId, $usuarioId]);

    $equipe = $stmt->fetch();

    if (!$equipe) {
        $pdo->rollBack();
        erro('Equipe não encontrada.', 404);
    }

    // Bloqueia o jogador
    $stmt = $pdo->prepare("
        SELECT id, nome, preco_base, ativo
        FROM jogadores
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$jogadorId]);

    $jogador = $stmt->fetch();

    if (!$jogador || (int) $jogador['ativo'] !== 1) {
        $pdo->rollBack();
        erro('Jogador indisponível.', 404);
    }

    $preco = (float) $jogador['preco_base'];
    $saldo = (float) $equipe['saldo'];

    if (!is_finite($preco) || $preco < 0) {
        throw new RuntimeException('Preço do jogador inválido no banco.');
    }

    // Verifica contratação anterior
    $stmt = $pdo->prepare("
        SELECT id, ativo
        FROM elenco
        WHERE equipe_id = ?
          AND jogador_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$equipeId, $jogadorId]);

    $contratacaoAnterior = $stmt->fetch();

    $stmt = $pdo->prepare('SELECT 1 FROM emprestimos WHERE equipe_id = ? AND jogador_id = ?');
    $stmt->execute([$equipeId, $jogadorId]);
    if ($stmt->fetch()) {
        $pdo->rollBack();
        erro('Esse jogador está emprestado. Chame-o de volta em Elenco.', 409);
    }
    if ($contratacaoAnterior && (int) $contratacaoAnterior['ativo'] === 1) {
        $pdo->rollBack();
        erro('Esse jogador já pertence ao elenco.', 409);
    }

    // Verifica saldo
    if ($saldo < $preco) {
        $pdo->rollBack();
        erro('Saldo insuficiente.', 400);
    }

    // Desconta o valor
    $stmt = $pdo->prepare("
        UPDATE equipes
        SET saldo = saldo - ?
        WHERE id = ?
          AND usuario_id = ?
    ");

    $stmt->execute([$preco, $equipeId, $usuarioId]);

    if ($contratacaoAnterior) {

        // Reativa contratação anterior
        $stmt = $pdo->prepare("
            UPDATE elenco
            SET preco_compra = ?,
                ativo = 1,
                contratado_em = CURRENT_TIMESTAMP
            WHERE id = ?
        ");

        $stmt->execute([
            $preco,
            $contratacaoAnterior['id']
        ]);

    } else {

        // Cria nova contratação
        $stmt = $pdo->prepare("
            INSERT INTO elenco
                (equipe_id, jogador_id, preco_compra, ativo)
            VALUES (?, ?, ?, 1)
        ");

        $stmt->execute([
            $equipeId,
            $jogadorId,
            $preco
        ]);
    }

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Jogador contratado com sucesso!',
        'contratacao' => [
            'equipe_id' => (int) $equipeId,
            'jogador_id' => (int) $jogadorId,
            'jogador' => $jogador['nome'],
            'preco_compra' => $preco
        ]
    ], 201);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
