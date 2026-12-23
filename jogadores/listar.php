
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

require_once __DIR__ . '/../db.php';

$clubeId = $_GET['clube_id'] ?? null;
$posicao = strtoupper(trim((string) ($_GET['posicao'] ?? '')));
$busca = trim((string) ($_GET['busca'] ?? ''));

$posicoesValidas = ['GOL', 'ZAG', 'LAT', 'MEI', 'ATA'];

if ($clubeId !== null) {
    $clubeId = filter_var($clubeId, FILTER_VALIDATE_INT);

    if (!$clubeId || $clubeId <= 0) {
        erro('ID do clube inválido.');
    }
}

if ($posicao !== '' && !in_array($posicao, $posicoesValidas, true)) {
    erro('Posição inválida.');
}

if (mb_strlen($busca, 'UTF-8') > 100) {
    erro('A busca deve ter no máximo 100 caracteres.');
}

$sql = "
    SELECT
        j.id,
        j.nome,
        j.posicao,
        j.forca,
        j.nota_ataque,
        j.nota_passe,
        j.nota_defesa,
        j.nota_goleiro,
        j.preco_base,
        c.id AS clube_id,
        c.nome AS clube,
        c.sigla AS sigla_clube
    FROM jogadores j
    INNER JOIN clubes c ON c.id = j.clube_id
    WHERE j.ativo = 1
";

$parametros = [];

if ($clubeId !== null) {
    $sql .= " AND j.clube_id = ?";
    $parametros[] = $clubeId;
}

if ($posicao !== '') {
    $sql .= " AND j.posicao = ?";
    $parametros[] = $posicao;
}

if ($busca !== '') {
    $sql .= " AND j.nome LIKE ?";
    $parametros[] = '%' . $busca . '%';
}

$sql .= " ORDER BY j.forca DESC, j.nome ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);

$jogadores = $stmt->fetchAll();

responder([
    'sucesso' => true,
    'total' => count($jogadores),
    'jogadores' => $jogadores
]);
