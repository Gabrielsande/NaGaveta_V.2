<?php
require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');
$usuarioId = exigirLogin();

$entrada = lerEntrada();

$codigo = strtoupper(
    preg_replace('/[^A-Z0-9]/', '', (string)($entrada['codigo'] ?? ''))
);

$nomeTime = trim((string)($entrada['nome_time'] ?? 'Meu Time'));

$formacaoId = isset($entrada['formacao_id'])
    ? (int)$entrada['formacao_id']
    : 0;

$logoPath = trim((string)($entrada['logo_path'] ?? ''));

$pronto = !empty($entrada['pronto']) ? 1 : 0;

if (strlen($codigo) < 1) {
    erro('Código da sala inválido.');
}

if ($nomeTime === '' || mb_strlen($nomeTime) > 100) {
    erro('Informe um nome de time válido.');
}

if ($formacaoId <= 0) {
    erro('Escolha uma formação.');
}

require_once __DIR__ . '/../db.php';

$stmt = $pdo->prepare("
    SELECT id
    FROM salas_online
    WHERE codigo = ?
    LIMIT 1
");
$stmt->execute([$codigo]);

$sala = $stmt->fetch();

if (!$sala) {
    erro('Sala não encontrada.', 404);
}

$salaId = (int)$sala['id'];

// Confirma que o usuário participa da sala
$stmt = $pdo->prepare("
    SELECT id
    FROM salas_online_jogadores
    WHERE sala_id = ?
      AND usuario_id = ?
    LIMIT 1
");
$stmt->execute([$salaId, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Você não participa desta sala.', 403);
}

// Confirma que a formação existe
$stmt = $pdo->prepare("
    SELECT id
    FROM formacoes
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$formacaoId]);

if (!$stmt->fetch()) {
    erro('Formação não encontrada.');
}

$stmt = $pdo->prepare("
    INSERT INTO salas_online_configuracoes
        (sala_id, usuario_id, nome_time, formacao_id, logo_path, pronto)
    VALUES (?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        nome_time = VALUES(nome_time),
        formacao_id = VALUES(formacao_id),
        logo_path = VALUES(logo_path),
        pronto = VALUES(pronto)
");

$stmt->execute([
    $salaId,
    $usuarioId,
    $nomeTime,
    $formacaoId,
    $logoPath !== '' ? $logoPath : null,
    $pronto
]);

responder([
    'sucesso' => true,
    'mensagem' => $pronto
        ? 'Configuração salva. Você está pronto!'
        : 'Configuração salva.',
    'pronto' => (bool)$pronto
]);