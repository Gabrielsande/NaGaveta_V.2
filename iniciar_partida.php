
<?php
require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');
iniciarSessao();
exigirLogin();

require_once __DIR__ . '/db.php';

$usuarioId = (int) $_SESSION['usuario_id'];

$entrada = lerEntrada();
$salaId = (int) ($entrada['sala_id'] ?? 0);

if ($salaId <= 0) {
    erro('Sala inválida.');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT id, status, criador_id
        FROM salas_online
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$salaId]);
    $sala = $stmt->fetch();

    if (!$sala) {
        $pdo->rollBack();
        erro('Sala não encontrada.', 404);
    }

    if ((int) $sala['criador_id'] !== $usuarioId) {
        $pdo->rollBack();
        erro('Somente quem criou a sala pode iniciar a partida.', 403);
    }

    if ($sala['status'] !== 'aguardando') {
        $pdo->rollBack();
        erro('Essa partida já foi iniciada ou finalizada.');
    }

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM salas_online_jogadores
        WHERE sala_id = ?
    ");

    $stmt->execute([$salaId]);
    $totalJogadores = (int) $stmt->fetchColumn();

    if ($totalJogadores !== 2) {
        $pdo->rollBack();
        erro('É necessário ter dois jogadores para iniciar.');
    }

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
        'sala_id' => $salaId,
        'status' => 'iniciada'
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
