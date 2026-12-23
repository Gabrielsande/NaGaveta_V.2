<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$tipo = (string) ($dados['tipo'] ?? '');
$nivel = filter_var($dados['nivel'] ?? null, FILTER_VALIDATE_INT);
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';
if (!in_array($tipo, ['orcamento', 'metas', 'estrutura'], true)) erro('Tipo de reunião inválido.');

$resultado = dirTransacao($pdo, $usuarioId, function (array $c, array $d, array $perf, ?array $copa, array $m) use ($pdo, $tipo, $nivel) {
    dirExigirAtiva($d);
    $cd = dirCd($d);
    $jogos = $perf['jogos'];
    $conf = (int) $d['confianca'];
    $meta = (int) $d['meta_posicao'];
    $pres = $m['presidente']['nome']; $fin = $m['financeiro']['nome'];
    $falas = []; $delta = 0; $veredito = 'NEGADO'; $valor = 0.0;

    if ($tipo === 'orcamento') {
        $falta = dirEspera($cd, 'orc', 3, $jogos);
        if ($falta > 0) throw new DirException('A diretoria financeira só reabre o orçamento depois de mais ' . $falta . ' jogo(s).');
        $tiers = dirOrcTiers();
        if (!$nivel || !isset($tiers[$nivel])) throw new DirException('Escolha o valor do orçamento.', 400);
        $t = $tiers[$nivel];
        $naMeta = $jogos >= 1 && $perf['posicao'] <= $meta;
        $chance = dirChanceOrc($t, $conf, $naMeta);
        $r = dirSorteio();
        $falas[] = ['quem' => 'voce', 'texto' => 'Preciso reforçar o elenco. Venho pedir uma verba de R$ ' . number_format($t['valor'], 2, ',', '.') . ' para contratações.'];
        if ($chance <= 0) {
            $veredito = 'NEGADO'; $delta = -2;
            $falas[] = ['quem' => 'financeiro', 'texto' => 'Neste momento a diretoria não tem confiança para ampliar o orçamento. Primeiro, resultados.'];
            $falas[] = ['quem' => 'presidente', 'texto' => 'Concordo com a ' . $fin . '. Vamos reavaliar quando o time reagir.'];
        } elseif ($r < $chance * 0.7) {
            $veredito = 'APROVADO'; $valor = $t['valor']; $delta = -1;
            $falas[] = ['quem' => 'financeiro', 'texto' => 'Fizemos as contas e conseguimos liberar o valor integral. Use bem.'];
            $falas[] = ['quem' => 'presidente', 'texto' => 'Aprovado. Agora a expectativa por resultados só aumenta, professor.'];
        } elseif ($r < $chance) {
            $veredito = 'PARCIAL'; $valor = round($t['valor'] / 2, 2); $delta = 0;
            $falas[] = ['quem' => 'financeiro', 'texto' => 'O caixa não comporta tudo. Podemos liberar a metade: R$ ' . number_format($valor, 2, ',', '.') . '.'];
            $falas[] = ['quem' => 'presidente', 'texto' => 'É o que dá para fazer agora. Se os resultados vierem, voltamos a conversar.'];
        } else {
            $veredito = 'NEGADO'; $delta = $nivel >= 2 ? -2 : -1;
            $falas[] = ['quem' => 'financeiro', 'texto' => 'Não será possível liberar esse valor agora. O orçamento está comprometido.'];
            $falas[] = ['quem' => 'presidente', 'texto' => 'Entenda, professor: não é pessoal, é planejamento.'];
        }
        if ($valor > 0) dirCaixa($pdo, $c, 'Verba aprovada em reunião de orçamento', $valor);
        $cd['orc'] = $jogos;
    } elseif ($tipo === 'metas') {
        $falta = dirEspera($cd, 'met', 4, $jogos);
        if ($falta > 0) throw new DirException('A diretoria só renegocia metas depois de mais ' . $falta . ' jogo(s).');
        if ($perf['temporada_encerrada']) throw new DirException('A temporada já acabou.');
        if (!$nivel || !isset(DIR_METAS[$nivel])) throw new DirException('Escolha uma meta válida.', 400);
        if ($nivel === $meta) throw new DirException('Essa já é a meta atual da temporada.');
        $so = $pdo->prepare("SELECT id, estado FROM diretoria_objetivos WHERE carreira_id = ? AND temporada_id = ? AND codigo = 'liga' FOR UPDATE");
        $so->execute([$c['carreira_id'], $c['temporada_id']]);
        $obj = $so->fetch();
        if (!$obj || $obj['estado'] !== 'ABERTO') throw new DirException('O objetivo do campeonato já foi decidido.');
        $mais = $nivel < $meta;  // posição menor = meta mais difícil
        $novaMeta = DIR_METAS[$nivel];
        $falas[] = ['quem' => 'voce', 'texto' => $mais
            ? 'Quero propor uma meta mais ousada: ' . $novaMeta['nome'] . '. Acredito no potencial deste time.'
            : 'Precisamos ser realistas. Proponho ajustar a meta para: ' . $novaMeta['nome'] . '.'];
        if ($mais) {
            $chance = $conf >= 40 ? 0.85 : 0.6;
            $aprovado = dirSorteio() < $chance;
            if ($aprovado) {
                $veredito = 'APROVADO'; $delta = 2;
                $falas[] = ['quem' => 'presidente', 'texto' => 'Gosto de treinador ambicioso! Aceito a meta, e a recompensa vai subir junto.'];
            } else {
                $delta = -1;
                $falas[] = ['quem' => 'presidente', 'texto' => 'Ambição é bom, mas vamos manter os pés no chão por enquanto.'];
            }
        } else {
            if ($conf < 45) {
                $aprovado = false; $delta = -3;
                $falas[] = ['quem' => 'presidente', 'texto' => 'Pedir meta menor com os resultados que estamos tendo? Não temos confiança para isso.'];
            } else {
                $chance = dirClamp(0.35 + ($conf - 45) / 100, 0.1, 0.85);
                $aprovado = dirSorteio() < $chance;
                if ($aprovado) {
                    $veredito = 'APROVADO'; $delta = -4;
                    $falas[] = ['quem' => 'presidente', 'texto' => 'Está bem, vamos ajustar. Mas a recompensa também será menor, e isso fica registrado.'];
                } else {
                    $delta = -3;
                    $falas[] = ['quem' => 'presidente', 'texto' => 'Não. O clube tem uma exigência e ela vai ser mantida.'];
                }
            }
        }
        if ($aprovado) {
            $pdo->prepare("UPDATE diretoria_objetivos SET titulo = ?, meta = ?, recompensa = ? WHERE id = ?")
                ->execute([$novaMeta['nome'], $nivel, $novaMeta['rec'], $obj['id']]);
            dirSalvar($pdo, $c['carreira_id'], ['meta_posicao' => $nivel]);
            $valor = $novaMeta['rec'];
        }
        $cd['met'] = $jogos;
    } else { // estrutura
        $falta = dirEspera($cd, 'est', 5, $jogos);
        if ($falta > 0) throw new DirException('Novas obras só serão discutidas depois de mais ' . $falta . ' jogo(s).');
        $nv = (int) $d['estrutura'];
        if ($nv >= count(DIR_ESTRUTURA)) throw new DirException('A estrutura do clube já está no nível máximo.');
        $custo = dirCustoEstrutura($nv);
        $falas[] = ['quem' => 'voce', 'texto' => 'Quero propor melhorias na estrutura: estádio e centro de treinamento nível ' . DIR_ESTRUTURA[$nv + 1] . '.'];
        if ($c['saldo'] < $custo) {
            $delta = -1;
            $falas[] = ['quem' => 'financeiro', 'texto' => 'A obra custa R$ ' . number_format($custo, 2, ',', '.') . ' e o caixa não comporta agora.'];
            $falas[] = ['quem' => 'presidente', 'texto' => 'Boa ideia, mas sem caixa não tem obra. Volte quando tivermos o valor.'];
        } elseif ($conf < 50) {
            $delta = -1;
            $falas[] = ['quem' => 'presidente', 'texto' => 'Investir em obra com a confiança lá embaixo? Primeiro, resultado em campo.'];
        } else {
            $chance = dirClamp(0.7 + ($conf - 50) / 150, 0.1, 0.95);
            if (dirSorteio() < $chance) {
                $veredito = 'APROVADO'; $valor = $custo; $delta = 2;
                dirCaixa($pdo, $c, 'Obras: estrutura ' . DIR_ESTRUTURA[$nv + 1], -$custo);
                dirSalvar($pdo, $c['carreira_id'], ['estrutura' => $nv + 1, 'torcida' => (int) min(100, (int) $d['torcida'] + 4)]);
                $falas[] = ['quem' => 'financeiro', 'texto' => 'Aprovado! Vamos investir R$ ' . number_format($custo, 2, ',', '.') . ' na obra.'];
                $falas[] = ['quem' => 'presidente', 'texto' => 'Isso vai aumentar a bilheteria e deixar a torcida mais feliz. Bom projeto, professor.'];
            } else {
                $delta = -1;
                $falas[] = ['quem' => 'presidente', 'texto' => 'Agora não. Deixe o projeto para a próxima janela.'];
            }
        }
        $cd['est'] = $jogos;
    }
    $novaConf = (int) dirClamp($conf + $delta, 0, 100);
    dirSalvar($pdo, $c['carreira_id'], ['confianca' => $novaConf, 'cd' => $cd]);
    return ['tipo' => 'reuniao', 'reuniao' => $tipo, 'veredito' => $veredito, 'valor' => $valor, 'delta' => $novaConf - $conf, 'falas' => $falas];
});

$estado = dirEstadoCompleto($pdo, $usuarioId);
$estado['acao'] = $resultado;
responder($estado);
