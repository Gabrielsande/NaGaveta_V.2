
<?php
require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');
iniciarSessao();
exigirLogin();

require_once __DIR__ . '/db.php';

$usuarioId = (int) $_SESSION['usuario_id'];

try {
    $pdo->beginTransaction();

    // Verifica se o jogador já está em uma sala aguardando.
    $stmt = $pdo->prepare("
        SELECT s.id
        FROM salas_online s
        INNER JOIN salas_online_jogadores sj
            ON sj.sala_id = s.id
        WHERE sj.usuario_id = ?
          AND s.status = 'aguardando'
        LIMIT 1
    ");
    $stmt->execute([$usuarioId]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        erro('Você já está em uma sala aguardando outro jogador.');
    }

    // Gera um código exclusivo.
    do {
        $codigo = strtoupper(bin2hex(random_bytes(4)));

        $stmt = $pdo->prepare(
            "SELECT id FROM salas_online WHERE codigo = ?"
        );
        $stmt->execute([$codigo]);
    } while ($stmt->fetch());

    // Cria a sala.
    $stmt = $pdo->prepare("
        INSERT INTO salas_online
            (codigo, criador_id, status, max_jogadores)
        VALUES (?, ?, 'aguardando', 2)
    ");
    $stmt->execute([$codigo, $usuarioId]);

    $salaId = (int) $pdo->lastInsertId();

    // Adiciona o criador como primeiro jogador.
    $stmt = $pdo->prepare("
        INSERT INTO salas_online_jogadores
            (sala_id, usuario_id)
        VALUES (?, ?)
    ");
    $stmt->execute([$salaId, $usuarioId]);

    $pdo->commit();

    responder([
        'sucesso' => true,
        'mensagem' => 'Sala criada com sucesso!',
        'sala' => [
            'id' => $salaId,
            'codigo' => $codigo,
            'status' => 'aguardando',
            'jogadores' => 1,
            'max_jogadores' => 2
        ]
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}
