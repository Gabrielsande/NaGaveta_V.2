<?php
function bancoTabela(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS escalacao_banco (id INT AUTO_INCREMENT PRIMARY KEY, escalacao_id INT NOT NULL, jogador_id INT NOT NULL, ordem INT NOT NULL DEFAULT 0, KEY (escalacao_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
// Posições do campo para uma formação (linha do banco `formacoes`).
function slotsDaFormacao(array $f): array {
    $s = ['GOL'];
    $d = (int) $f['defensores'];
    if ($d === 4)      { $s = array_merge($s, ['ZAG1', 'ZAG2', 'LAT1', 'LAT2']); }
    elseif ($d === 5)  { $s = array_merge($s, ['ZAG1', 'ZAG2', 'ZAG3', 'LAT1', 'LAT2']); }
    else for ($i = 1; $i <= $d; $i++) $s[] = 'ZAG' . $i;
    for ($i = 1; $i <= (int) $f['meio_campistas']; $i++) $s[] = 'MEI' . $i;
    for ($i = 1; $i <= (int) $f['atacantes']; $i++) $s[] = 'ATA' . $i;
    return $s;
}

// Estilos de jogo do time: multiplicadores sobre o ataque (gols marcados) e a defesa (gols sofridos).
const ESTILOS_TATICOS = [
    'EQUILIBRADO' => ['nome' => 'Equilibrado', 'ataque' => 1.00, 'defesa' => 1.00,
        'descricao' => 'O time se divide bem entre atacar e defender, sem riscos extras. Não favorece nem prejudica nenhum setor.'],
    'OFENSIVO' => ['nome' => 'Ofensivo', 'ataque' => 1.10, 'defesa' => 0.92,
        'descricao' => 'Joga mais adiantado e finaliza mais. Cria mais chances de gol, mas deixa espaços nas costas da defesa.'],
    'DEFENSIVO' => ['nome' => 'Defensivo', 'ataque' => 0.90, 'defesa' => 1.10,
        'descricao' => 'Mantém a linha mais baixa e protege a área. Sofre menos gols, mas cria menos chances de ataque.'],
    'TOQUE_DE_BOLA' => ['nome' => 'Toque de bola', 'ataque' => 1.05, 'defesa' => 0.98,
        'descricao' => 'Troca muitos passes curtos para controlar a posse e cansar o adversário. Ataca com paciência, mas perder a bola no meio pode gerar contra-ataques.'],
    'PELAS_LATERAIS' => ['nome' => 'Pelas laterais', 'ataque' => 1.07, 'defesa' => 0.96,
        'descricao' => 'Laterais e pontas avançam pelos lados para cruzar na área. Ataca bem, mas os corredores às costas dos laterais ficam abertos.'],
    'CONTRA_ATAQUE' => ['nome' => 'Contra-ataque', 'ataque' => 0.97, 'defesa' => 1.06,
        'descricao' => 'Espera o adversário avançar e sai em velocidade ao recuperar a bola. Boa solidez defensiva, mas cria poucas chances se o jogo ficar travado.'],
    'RETRANCA' => ['nome' => 'Retranca', 'ataque' => 0.85, 'defesa' => 1.15,
        'descricao' => 'Todos se fecham perto da própria área, protegendo o resultado. A defesa fica muito forte, mas o time quase não ataca.'],
    'PRESSAO_TOTAL' => ['nome' => 'Pressão total no ataque', 'ataque' => 1.15, 'defesa' => 0.88,
        'descricao' => 'Marcação alta e todo mundo no campo de ataque para roubar a bola perto do gol. Gera muitas chances, mas a defesa fica exposta a qualquer bola longa.'],
];

// Efeito da formação: mais atacantes = mais ataque; mais defensores = mais defesa; o meio-campo ajuda os dois.
function modFormacao(array $f): array {
    $d = (int) $f['defensores']; $m = (int) $f['meio_campistas']; $a = (int) $f['atacantes'];
    return [
        'ataque' => round(1 + 0.04 * ($a - 3) + 0.01 * ($m - 4), 3),
        'defesa' => round(1 + 0.04 * ($d - 4) + 0.01 * ($m - 4), 3),
    ];
}

// Formação + estilo combinados.
function modTatica(array $f, string $estilo): array {
    $m = modFormacao($f);
    $e = ESTILOS_TATICOS[$estilo] ?? ESTILOS_TATICOS['EQUILIBRADO'];
    return ['ataque' => $m['ataque'] * $e['ataque'], 'defesa' => $m['defesa'] * $e['defesa']];
}
