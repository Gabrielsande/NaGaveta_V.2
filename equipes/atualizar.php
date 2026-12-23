
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('PUT');

$usuarioId = exigirLogin();

$dados = lerEntrada();

$id = filter_var(
    $dados['id'] ?? null,
    FILTER_VALIDATE_INT
);

$nome = trim((string) ($dados['nome'] ?? ''));

if (!$id || $id <= 0) {
    erro('ID da equipe inválido.');
}

if ($nome === '') {
    erro('O nome da equipe é obrigatório.');
}

if (mb_strlen($nome, 'UTF-8') > 100) {
    erro('O nome deve ter no máximo 100 caracteres.');
}

require_once __DIR__ . '/../db.php';

$sql = "
    UPDATE equipes
    SET nome = ?
    WHERE id = ?
      AND usuario_id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nome, $id, $usuarioId]);

if ($stmt->rowCount() === 0) {

    $verificar = $pdo->prepare("
        SELECT id, nome
        FROM equipes
        WHERE id = ?
          AND usuario_id = ?
    ");

    $verificar->execute([$id, $usuarioId]);

    $equipe = $verificar->fetch();

    if (!$equipe) {
        erro('Equipe não encontrada.', 404);
    }
}

responder([
    'sucesso' => true,
    'mensagem' => 'Equipe atualizada com sucesso!',
    'equipe' => [
        'id' => (int) $id,
        'nome' => $nome
    ]
]);
