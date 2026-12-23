
<?php

require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');

$in = lerEntrada();

$nome  = trim((string) ($in['nome'] ?? ''));
$email = strtolower(trim((string) ($in['email'] ?? '')));
$senha = (string) ($in['senha'] ?? '');

// Validação
if ($nome === '' || $email === '' || $senha === '') {
    erro('Preencha nome, e-mail e senha.');
}

if (mb_strlen($nome, 'UTF-8') > 100) {
    erro('O nome deve ter no máximo 100 caracteres.');
}

if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    erro('E-mail inválido.');
}

if (strlen($senha) < 6) {
    erro('A senha deve ter no mínimo 6 caracteres.');
}

if (strlen($senha) > 72) {
    erro('A senha deve ter no máximo 72 caracteres.');
}

// Banco de dados
require_once __DIR__ . '/db.php';

try {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO usuarios (nome, email, senha_hash)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $nome,
        $email,
        $senhaHash
    ]);

    $usuarioId = (int) $pdo->lastInsertId();

} catch (PDOException $e) {

    if (($e->errorInfo[1] ?? 0) === 1062) {
        erro('E-mail já cadastrado.', 409);
    }

    throw $e;
}

responder([
    'sucesso' => true,
    'mensagem' => 'Cadastro realizado com sucesso.',
    'usuario' => [
        'id' => $usuarioId,
        'nome' => $nome,
        'email' => $email
    ]
], 201);
