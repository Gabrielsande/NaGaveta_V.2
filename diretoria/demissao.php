<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$acao = (string) ($dados['acao'] ?? '');
if (!in_array($acao, ['pedir', 'aceitar_oferta', 'confirmar', 'encerrar'], true)) erro('Ação inválida.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';

/* Encerrar a carreira (depois de demitido ou de pedir demissão): libera para criar uma nova. */
if ($acao === 'encerrar') {
    dirTabelas($pdo);
    $r = dirSincronizar($pdo, $usuarioId);
    if (!$r) erro('Nenhuma carreira encontrada.', 404);
    if ($r['d']['status'] === 'ATIVA') erro('Seu contrato ainda está ativo.', 409);
    $pdo->prepare("UPDATE carreiras SET status = 'FINALIZADA' WHERE id = ? AND usuario_id = ?")->execute([$r['c']['carreira_id'], $usuarioId]);
    responder(['sucesso' => true, 'acao' => ['tipo' => 'encerrada']]);
}

$resultado = dirTransacao($pdo, $usuarioId, function (array $c, array $d, array $perf, ?array $copa, array $m) use ($pdo, $acao) {
    dirExigirAtiva($d);
    $conf = (int) $d['confianca']; $cd = dirCd($d); $jogos = $perf['jogos'];
    $pres = $m['presidente']['nome'];
    $oferta = null;
    if ($conf >= 55 && dirEspera($cd, 'ret', 6, $jogos) === 0) $oferta = round(5 + $conf / 10, 1);

    if ($acao === 'pedir') {
        $falas = [['quem' => 'voce', 'texto' => 'Presidente, preciso conversar. Estou pensando em deixar o cargo.']];
        if ($oferta !== null) {
            $falas[] = ['quem' => 'presidente', 'texto' => 'Calma, professor. Você tem a nossa confiança. Que tal ficar? Posso liberar R$ ' . number_format($oferta, 2, ',', '.') . ' para você investir no elenco.'];
        } elseif ($conf >= 40) {
            $falas[] = ['quem' => 'presidente', 'texto' => 'É uma pena. Eu preferia que ficasse, mas respeito a sua decisão se for definitiva.'];
        } else {
            $falas[] = ['quem' => 'presidente', 'texto' => 'Sendo bem sincero, talvez seja melhor para os dois lados. Se é o que quer, vamos formalizar.'];
        }
        return ['tipo' => 'demissao_etapa', 'etapa' => 'PERSUADIR', 'oferta' => $oferta, 'falas' => $falas];
    }
    if ($acao === 'aceitar_oferta') {
        if ($oferta === null) throw new DirException('A diretoria não tem uma proposta de permanência agora.');
        dirCaixa($pdo, $c, 'Verba de permanência oferecida pela diretoria', $oferta);
        $cd['ret'] = $jogos;
        dirSalvar($pdo, $c['carreira_id'], ['confianca' => (int) min(100, $conf + 8), 'cd' => $cd]);
        dirMsg($pdo, $c['carreira_id'], 'presidente', 'Que bom que você ficou', 'Contamos com você, professor. A verba extra já está no caixa. Agora é hora de entregar resultados.', 'bom');
        return ['tipo' => 'demissao_etapa', 'etapa' => 'FICOU', 'valor' => $oferta,
                'falas' => [['quem' => 'voce', 'texto' => 'Vocês me convenceram. Vou ficar e honrar essa confiança.'],
                            ['quem' => 'presidente', 'texto' => 'Era o que eu queria ouvir. Conto com você!']]];
    }
    // confirmar
    dirSalvar($pdo, $c['carreira_id'], ['status' => 'DEMISSAO_PEDIDA', 'motivo_saida' => 'Pedido de demissão do treinador.']);
    dirMsg($pdo, $c['carreira_id'], 'presidente', 'Demissão aceita', 'Respeitamos a sua decisão e agradecemos pelo tempo que esteve conosco. As portas do clube estarão sempre abertas.', 'neutro');
    return ['tipo' => 'demissao_etapa', 'etapa' => 'SAIU',
            'falas' => [['quem' => 'voce', 'texto' => 'Minha decisão está tomada. Obrigado por tudo.'],
                        ['quem' => 'presidente', 'texto' => 'Respeitamos. Boa sorte na sua próxima jornada, professor.']]];
});

$estado = dirEstadoCompleto($pdo, $usuarioId);
$estado['acao'] = $resultado;
responder($estado);
