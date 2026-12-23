
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

require_once __DIR__ . '/../db.php';

$sql = "SELECT id, nome, sigla, divisao
        FROM clubes
        ORDER BY nome ASC";

$stmt = $pdo->query($sql);

$clubes = $stmt->fetchAll();

// Logado e com carreira: mostra a divisão atual daquele save (após acessos e rebaixamentos).
// ?base=1 devolve a original (tela de criar uma carreira nova).
iniciarSessao();
if (empty($_GET['base']) && !empty($_SESSION['usuario_id'])) {
    require_once __DIR__ . '/../inc/divisao.php';
    garantirTabelaDivisoes($pdo);
    $s = $pdo->prepare("SELECT id, temporada_atual FROM carreiras WHERE usuario_id = ? ORDER BY id DESC LIMIT 1");
    $s->execute([(int) $_SESSION['usuario_id']]);
    if ($car = $s->fetch()) {
        $divs = divisoesClubes($pdo, (int) $car['id'], (int) $car['temporada_atual']);
        foreach ($clubes as &$c) $c['divisao'] = $divs[$c['id']];
        unset($c);
    }
}

responder([
    'sucesso' => true,
    'total' => count($clubes),
    'clubes' => $clubes
]);
