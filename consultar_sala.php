
<?php
require_once __DIR__ . '/resposta.php';

exigirMetodo('GET');
iniciarSessao();
exigirLogin();

require_once __DIR__ . '/db.php';

$usuarioId = (int) $_SESSION['usuario_id'];
$salaId = (int) ($_GET['sala_id'] ?? 0);

if ($salaId <= 0) {
    erro('Sala inválida.');
}

$stmt = $pdo->prepare("
    SELECT
        s.id,
        s.codigo,
        s.status,
        s.max_jogadores,
        s.criador_id,
        s.criada_em,
        s.iniciada_em
    FROM salas_online s
    INNER JOIN salas_online_jogadores sj
        ON sj.sala_id = s.id
    WHERE s.id = ?
      AND sj.usuario_id = ?
    LIMIT 1
");

$stmt->execute([$salaId, $usuarioId]);
$sala = $stmt->fetch();

if (!$sala) {
    erro('Sala não encontrada ou você não participa dela.', 404);
}

$stmt = $pdo->prepare("
    SELECT
        u.id,
        u.nome,
        sj.entrou_em
    FROM salas_online_jogadores sj
    INNER JOIN usuarios u
        ON u.id = sj.usuario_id
    WHERE sj.sala_id = ?
    ORDER BY sj.entrou_em ASC
");

$stmt->execute([$salaId]);
$jogadores = $stmt->fetchAll();

responder([
    'sucesso' => true,
    'sala' => [
        'id' => (int) $sala['id'],
        'codigo' => $sala['codigo'],
        'status' => $sala['status'],
        'max_jogadores' => (int) $sala['max_jogadores'],
        'total_jogadores' => count($jogadores),
        'pode_iniciar' => count($jogadores) === 2
            && $sala['status'] === 'aguardando',
        'sou_criador' => (int) $sala['criador_id'] === $usuarioId,
        'jogadores' => $jogadores
    ]
]);
