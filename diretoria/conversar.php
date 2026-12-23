<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$topico = (string) ($dados['topico'] ?? '');
$opcao = (string) ($dados['opcao'] ?? '');
$conversas = null;
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';
$conversas = dirConversas();
if (!isset($conversas[$topico]['opcoes'][$opcao])) erro('Opção de conversa inválida.');
$op = $conversas[$topico]['opcoes'][$opcao];

$resultado = dirTransacao($pdo, $usuarioId, function (array $c, array $d, array $perf, ?array $copa, array $m) use ($pdo, $topico, $op) {
    dirExigirAtiva($d);
    $cd = dirCd($d);
    $jogos = $perf['jogos'];
    $falta = dirEspera($cd, 'conv', 1, $jogos);
    if ($falta > 0) throw new DirException('A diretoria só recebe você de novo depois de mais ' . $falta . ' jogo(s).');
    $conf = (int) $d['confianca'];
    $pres = $m['presidente']['nome'];
    $falas = [['quem' => 'voce', 'texto' => $op['voce']]];
    $premio = 0.0; $delta = 0; $resultado = 'BOM';
    $promessa = $d['promessa'] ? json_decode($d['promessa'], true) : null;

    if (isset($op['promessa'])) {
        if ($promessa) throw new DirException('Você já tem uma promessa em andamento com a diretoria.');
        if ($perf['temporada_encerrada']) throw new DirException('A temporada já acabou.');
        $req = (int) $op['promessa'];
        if ($perf['total_jogos'] - $jogos < $req) throw new DirException('Não restam jogos suficientes para essa promessa.');
        $promessa = ['req' => $req, 'base' => $jogos, 'ate' => $jogos + $req];
        $delta = (int) $op['ganho'];
        $falas[] = ['quem' => 'presidente', 'texto' => $op['bom']];
    } else {
        $chance = dirChanceConversa($topico, $op, $conf);
        $ok = dirSorteio() < $chance;
        if ($ok) {
            $delta = (int) $op['ganho'];
            $premio = (float) ($op['premio'] ?? 0);
            $falas[] = ['quem' => 'presidente', 'texto' => $op['bom']];
        } else {
            $resultado = 'RUIM';
            $delta = (int) $op['perda'];
            $falas[] = ['quem' => 'presidente', 'texto' => $op['ruim']];
        }
    }
    if ($premio > 0) {
        dirCaixa($pdo, $c, 'Verba extra liberada pela diretoria', $premio);
        $falas[] = ['quem' => 'financeiro', 'texto' => 'Vou transferir R$ ' . number_format($premio, 2, ',', '.') . ' para o caixa do clube.'];
    }
    $novaConf = (int) dirClamp($conf + $delta, 0, 100);
    $cd['conv'] = $jogos;
    dirSalvar($pdo, $c['carreira_id'], ['confianca' => $novaConf, 'cd' => $cd, 'promessa' => $promessa]);
    return ['resultado' => $resultado, 'delta' => $novaConf - $conf, 'premio' => $premio, 'falas' => $falas, 'tipo' => 'conversa'];
});

$estado = dirEstadoCompleto($pdo, $usuarioId);
$estado['acao'] = $resultado;
responder($estado);
