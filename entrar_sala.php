
<?php
require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');
iniciarSessao();
exigirLogin();

require_once __DIR__ . '/db.php';

$usuarioId = (int) $_SESSION['usuario_id'];

$entrada = lerEntrada();
$codigo = strtoupper(trim((string) ($entrada['codigo'] ?? '')));

if ($codigo === '') {
    erro('Informe o código da sala.');
}

try {
    $pdo->beginTransaction();

    // Localiza e bloqueia a sala durante a entrada.
    $stmt = $pdo->prepare("
        SELECT id, codigo, status, max_jogadores
        FROM salas_online
        WHERE codigo = ?
        FOR UPDATE
    ");
    $stmt->execute([$codigo]);
    $sala = $stmt->fetch();

    if (!$sala) {
        $pdo->rollBack();
        erro('Sala não encontrada.');
    }

    if ($sala['status'] !== 'aguardando') {
        $pdo->rollBack();
        erro('Essa sala não está mais disponível.');
    }

    // Verifica se o jogador já está na sala.
    $stmt = $pdo->prepare("
        SELECT id
        FROM salas_online_jogadores
        WHERE sala_id = ? AND usuario_id = ?
    ");
    $stmt->execute([$sala['id'], $usuarioId]);

    if ($stmt->fetch()) {
        $pdo->commit();

        responder([
            'sucesso' => true,
            'mensagem' => 'Você já está nessa sala.',
            'sala' => [
                'id' => (int) $sala['id'],
                'codigo' => $sala['codigo'],
                'status' => $sala['status']
            ]
        ]);
    }

    // Conta os jogadores atuais.
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM salas_online_jogadores
        WHERE sala_id = ?
    ");
    $stmt->execute([$sala['id']]);
    $totalJogadores = (int) $stmt->fetchColumn();

    if ($totalJogadores >= (int) $sala['max_jogadores']) {
        $pdo->rollBack();
        erro('Essa sala já está cheia.');
    }

    // Adiciona o segundo jogador.
    $stmt = $pdo->prepare("
        INSERT INTO salas_online_jogadores
            (sala_id, usuario_id)
        VALUES (?, ?)
    ");
    $stmt->execute([$sala['id'], $usuarioId]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Você entrou na sala!',
        'sala' => [
            'id' => (int) $sala['id'],
            'codigo' => $sala['codigo'],
            'status' => 'aguardando',
            'jogadores' => $totalJogadores + 1,
            'max_jogadores' => (int) $sala['max_jogadores']
        ]
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
