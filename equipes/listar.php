
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

$usuarioId = exigirLogin();

require_once __DIR__ . '/../db.php';

$sql = "
    SELECT
        id,
        clube_id,
        nome,
        modo,
        saldo,
        criada_em
    FROM equipes
    WHERE usuario_id = ?
    ORDER BY criada_em DESC, id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$usuarioId]);

$equipes = $stmt->fetchAll();

foreach ($equipes as &$equipe) {
    $equipe['id'] = (int) $equipe['id'];
    $equipe['clube_id'] = $equipe['clube_id'] !== null
        ? (int) $equipe['clube_id']
        : null;
    $equipe['saldo'] = (float) $equipe['saldo'];
}
unset($equipe);

responder([
    'sucesso' => true,
    'total' => count($equipes),
    'equipes' => $equipes
]);
