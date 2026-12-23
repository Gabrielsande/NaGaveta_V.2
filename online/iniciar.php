<?php
require_once __DIR__ . '/../resposta.php';

exigirMetodo('POST');
$usuarioId = exigirLogin();

$entrada = lerEntrada();

$codigo = strtoupper(
    preg_replace('/[^A-Z0-9]/', '', (string)($entrada['codigo'] ?? ''))
);

if ($codigo === '') {
    erro('Código da sala inválido.');
}

require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();

    // Bloqueia a sala durante a tentativa de iniciar
    $stmt = $pdo->prepare("
        SELECT id, status, criador_id, max_jogadores
        FROM salas_online
        WHERE codigo = ?
        LIMIT 1
        FOR UPDATE
    ");
    $stmt->execute([$codigo]);

    $sala = $stmt->fetch();

    if (!$sala) {
        erro('Sala não encontrada.', 404);
    }

    $salaId = (int)$sala['id'];

    if ($sala['status'] !== 'aguardando') {
        erro('Esta sala não está aguardando início.');
    }

    // Apenas o criador pode iniciar
    if ((int)$sala['criador_id'] !== $usuarioId) {
        erro('Somente quem criou a sala pode iniciar.');
    }

    // Verifica se os dois participantes estão na sala
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT usuario_id)
        FROM salas_online_jogadores
        WHERE sala_id = ?
    ");
    $stmt->execute([$salaId]);

    $quantidadeJogadores = (int)$stmt->fetchColumn();

    if ($quantidadeJogadores < (int)$sala['max_jogadores']) {
        erro('É necessário que os dois jogadores estejam na sala.');
    }

    // Verifica se todos configuraram o time e estão prontos
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT usuario_id)
        FROM salas_online_configuracoes
        WHERE sala_id = ?
          AND pronto = 1
          AND formacao_id IS NOT NULL
          AND nome_time <> ''
    ");
    $stmt->execute([$salaId]);

    $quantidadeProntos = (int)$stmt->fetchColumn();

    if ($quantidadeProntos < (int)$sala['max_jogadores']) {
        erro('Os dois jogadores precisam configurar o time e clicar em Pronto.');
    }

    // Inicia a partida
    $stmt = $pdo->prepare("
        UPDATE salas_online
        SET status = 'iniciada',
            iniciada_em = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$salaId]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Partida iniciada!',
        'codigo' => $codigo
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}