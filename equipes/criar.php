
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');

$usuarioId = exigirLogin();

$dados = lerEntrada();

$nome = trim((string) ($dados['nome'] ?? ''));
$modo = strtoupper(trim((string) ($dados['modo'] ?? '')));

if ($nome === '') {
    erro('O nome da equipe é obrigatório.');
}

if (mb_strlen($nome, 'UTF-8') > 100) {
    erro('O nome deve ter no máximo 100 caracteres.');
}

if (!in_array($modo, ['ONLINE', 'CARREIRA'], true)) {
    erro('Modo inválido. Escolha ONLINE ou CARREIRA.');
}

require_once __DIR__ . '/../db.php';

$sql = "
    INSERT INTO equipes (usuario_id, nome, modo, saldo)
    VALUES (?, ?, ?, 0)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$usuarioId, $nome, $modo]);

$equipeId = (int) $pdo->lastInsertId();

responder([
    'sucesso' => true,
    'mensagem' => 'Equipe criada com sucesso!',
    'equipe' => [
        'id' => $equipeId,
        'usuario_id' => $usuarioId,
        'nome' => $nome,
        'modo' => $modo,
        'saldo' => 0
    ]
], 201);
