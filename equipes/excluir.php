
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('DELETE');

$usuarioId = exigirLogin();

$dados = lerEntrada();

$id = filter_var(
    $dados['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    erro('ID da equipe inválido.');
}

require_once __DIR__ . '/../db.php';

try {

    $pdo->beginTransaction();

    // Bloqueia a equipe durante a operação
    $stmt = $pdo->prepare("
        SELECT id
        FROM equipes
        WHERE id = ?
          AND usuario_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$id, $usuarioId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        erro('Equipe não encontrada.', 404);
    }

    // Verifica vínculos existentes
    $verificacoes = [
        [
            'sql' => "SELECT id FROM elenco WHERE equipe_id = ? LIMIT 1",
            'mensagem' => 'A equipe possui jogadores no elenco.'
        ],
        [
            'sql' => "SELECT id FROM carreiras WHERE equipe_id = ? LIMIT 1",
            'mensagem' => 'A equipe possui uma carreira vinculada.'
        ],
        [
            'sql' => "SELECT id FROM liga_participantes WHERE equipe_id = ? LIMIT 1",
            'mensagem' => 'A equipe participa de uma liga online.'
        ],
        [
            'sql' => "SELECT id FROM partidas_online WHERE equipe_casa_id = ? OR equipe_fora_id = ? LIMIT 1",
            'mensagem' => 'A equipe possui partidas online vinculadas.'
        ]
    ];

    foreach ($verificacoes as $verificacao) {

        $stmt = $pdo->prepare($verificacao['sql']);

        if (str_contains($verificacao['sql'], 'OR')) {
            $stmt->execute([$id, $id]);
        } else {
            $stmt->execute([$id]);
        }

        if ($stmt->fetch()) {
            $pdo->rollBack();

            erro($verificacao['mensagem'] . ' Não é possível excluir.', 409);
        }
    }

    // Exclui a equipe
    $stmt = $pdo->prepare("
        DELETE FROM equipes
        WHERE id = ?
          AND usuario_id = ?
    ");

    $stmt->execute([$id, $usuarioId]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Equipe excluída com sucesso!'
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
