<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$acao = (string) ($d['acao'] ?? 'estado');
if (!in_array($acao, ['estado', 'verba', 'reuniao', 'ler', 'demissao'], true)) erro('Ação inválida.');
require_once __DIR__ . '/../db.php';

const VMIN = 500, VMAX = 30000, FATOR = 2; // pedido de R$ 500 a R$ 30.000; cada R$ 1.000 derruba 2% da chance
const ESPERA = 120; // segundos entre um pedido/reunião e outro
const TOPICOS = ['planejamento' => [70, 4, 2], 'cobrar' => [40, 8, 6]]; // chance %, ganho, perda de confiança

$pdo->exec("CREATE TABLE IF NOT EXISTS diretoria_clube (
  carreira_id INT NOT NULL PRIMARY KEY,
  confianca INT NOT NULL DEFAULT 65,
  ultima_acao DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS diretoria_msgs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  carreira_id INT NOT NULL,
  ref VARCHAR(40) NOT NULL,
  remetente VARCHAR(30) NOT NULL,
  titulo VARCHAR(140) NOT NULL,
  texto TEXT NOT NULL,
  tom ENUM('bom','neutro','ruim') NOT NULL DEFAULT 'neutro',
  lida TINYINT(1) NOT NULL DEFAULT 0,
  criada_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_msg (carreira_id, ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$brl = fn($v) => 'R$ ' . number_format($v, 2, ',', '.');
$chanceDe = fn($conf, $v) => max(3, min(90, (int) round($conf - $v / 1000 * FATOR)));

try {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT c.id AS carreira_id, c.clube_id, e.id AS equipe_id FROM carreiras c
        JOIN equipes e ON e.id = c.equipe_id
        WHERE c.usuario_id = ? AND c.status = 'ATIVA' ORDER BY c.id DESC LIMIT 1 FOR UPDATE");
    $s->execute([$usuarioId]);
    $c = $s->fetch();
    if (!$c) throw new RuntimeException('Nenhuma carreira ativa.');

    $pdo->prepare("INSERT IGNORE INTO diretoria_clube (carreira_id) VALUES (?)")->execute([$c['carreira_id']]);
    $s = $pdo->prepare("SELECT confianca, TIMESTAMPDIFF(SECOND, ultima_acao, NOW()) AS seg FROM diretoria_clube WHERE carreira_id = ? FOR UPDATE");
    $s->execute([$c['carreira_id']]);
    $r = $s->fetch();
    $conf = (int) $r['confianca'];
    $espera = $r['seg'] === null ? 0 : max(0, ESPERA - (int) $r['seg']);
    $resp = ''; $veredito = ''; $valor = 0;

    if ($acao === 'demissao') {
        $pdo->prepare("UPDATE carreiras SET status = 'FINALIZADA' WHERE id = ?")->execute([$c['carreira_id']]);
        $pdo->commit();
        responder(['sucesso' => true, 'demitido' => true, 'mensagem' => 'Pedido de demissão aceito. Você deixou o clube.']);
    }
    if ($acao === 'ler') {
        $pdo->prepare("UPDATE diretoria_msgs SET lida = 1 WHERE carreira_id = ?")->execute([$c['carreira_id']]);
        $pdo->commit();
        responder(['sucesso' => true]);
    }

    // Cria uma mensagem da diretoria (só uma vez por "ref"). Devolve true se for nova.
    $ins = $pdo->prepare("INSERT IGNORE INTO diretoria_msgs (carreira_id, ref, remetente, titulo, texto, tom) VALUES (?,?,?,?,?,?)");
    $nova = function ($ref, $rem, $tit, $txt, $tom) use ($ins, $c) {
        $ins->execute([$c['carreira_id'], $ref, $rem, $tit, $txt, $tom]);
        return $ins->rowCount() === 1;
    };

    // Sincroniza: mensagem de início de temporada + uma mensagem por jogo finalizado
    $s = $pdo->prepare("SELECT id, numero, ano FROM temporadas WHERE carreira_id = ? ORDER BY numero DESC LIMIT 1");
    $s->execute([$c['carreira_id']]);
    $tp = $s->fetch();
    if ($tp) {
        $nova('temp:' . $tp['id'], 'presidente', 'Início da temporada ' . $tp['ano'],
            'Bem-vindo à temporada ' . $tp['numero'] . ' (' . $tp['ano'] . '). A diretoria confia no seu trabalho e espera uma campanha competitiva. Boa sorte, professor!', 'neutro');
        $s = $pdo->prepare("SELECT ca.id, ca.rodada, ca.clube_casa_id, ca.gols_casa, ca.gols_fora,
                IF(ca.clube_casa_id = ?, f.nome, h.nome) AS adv
            FROM calendario ca
            JOIN clubes h ON h.id = ca.clube_casa_id
            JOIN clubes f ON f.id = ca.clube_fora_id
            WHERE ca.temporada_id = ? AND ca.status = 'FINALIZADA'
              AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)
              AND NOT EXISTS (SELECT 1 FROM diretoria_msgs m WHERE m.carreira_id = ? AND m.ref = CONCAT('jogo:', ca.id))
            ORDER BY ca.rodada DESC LIMIT 10");
        $s->execute([$c['clube_id'], $tp['id'], $c['clube_id'], $c['clube_id'], $c['carreira_id']]);
        foreach (array_reverse($s->fetchAll()) as $g) {
            $casa = (int) $g['clube_casa_id'] === (int) $c['clube_id'];
            $pro = (int) ($casa ? $g['gols_casa'] : $g['gols_fora']);
            $contra = (int) ($casa ? $g['gols_fora'] : $g['gols_casa']);
            $pl = "$pro x $contra";
            if ($pro > $contra) {
                $dc = ($pro - $contra >= 3) ? 3 : 2; $tom = 'bom';
                $tit = "Vitória sobre {$g['adv']}";
                $txt = "Parabéns pelo resultado ($pl) na rodada {$g['rodada']}. A torcida e a diretoria estão satisfeitas.";
            } elseif ($pro === $contra) {
                $dc = 0; $tom = 'neutro';
                $tit = "Empate com {$g['adv']}";
                $txt = "O empate ($pl) não foi o ideal. Esperamos mais na próxima rodada.";
            } else {
                $dc = ($contra - $pro >= 3) ? -4 : -2; $tom = 'ruim';
                $tit = "Derrota para {$g['adv']}";
                $txt = "O resultado ($pl) preocupa. A diretoria cobra uma reação imediata.";
            }
            if ($nova('jogo:' . $g['id'], 'presidente', $tit, $txt, $tom)) $conf += $dc;
        }
        $conf = max(0, min(100, $conf));
    }

    if ($acao === 'verba' || $acao === 'reuniao') {
        if ($espera > 0) throw new RuntimeException("A diretoria só recebe você de novo em {$espera}s.");
        $sorteio = random_int(1, 100);
        $ref = ($acao === 'verba' ? 'v' : 'r') . bin2hex(random_bytes(6));

        if ($acao === 'verba') {
            $valor = round((float) ($d['valor'] ?? 0), 2);
            if ($valor < VMIN || $valor > VMAX) throw new RuntimeException('Peça um valor entre ' . $brl(VMIN) . ' e ' . $brl(VMAX) . '.');
            $chance = $chanceDe($conf, $valor);
            $ganho = 0;
            if ($sorteio <= $chance) {
                $veredito = 'APROVADO'; $ganho = $valor; $conf -= 2;
                $resp = 'Aprovado! A diretoria liberou ' . $brl($ganho) . '. Agora cobram resultados.';
                $nova($ref, 'financeiro', 'Verba aprovada', "Analisamos o pedido de {$brl($valor)} e aprovamos o valor integral. Use bem esse dinheiro.", 'bom');
            } else {
                $veredito = 'NEGADO'; $conf -= 3;
                $resp = 'Pedido negado. A diretoria diz que o orçamento está comprometido.';
                $nova($ref, 'financeiro', 'Verba negada', "Após análise, o pedido de {$brl($valor)} foi negado. Apresente resultados e tente de novo.", 'ruim');
            }
            if ($ganho > 0) $pdo->prepare("UPDATE equipes SET saldo = saldo + ? WHERE id = ?")->execute([$ganho, $c['equipe_id']]);
        } else {
            $t = TOPICOS[$d['topico'] ?? ''] ?? null;
            if (!$t) throw new RuntimeException('Assunto inválido.');
            if ($sorteio <= $t[0]) {
                $conf += $t[1];
                $resp = 'A reunião foi ótima! A diretoria gostou da sua postura (+' . $t[1] . ' de confiança).';
                $nova($ref, 'presidente', 'Reunião produtiva', 'Gostamos da sua postura na reunião. Continue assim.', 'bom');
            } else {
                $conf -= $t[2];
                $resp = 'A reunião não foi bem. A diretoria saiu insatisfeita (-' . $t[2] . ' de confiança).';
                $nova($ref, 'presidente', 'Reunião tensa', 'Saímos da reunião insatisfeitos. Esperamos mais do seu trabalho.', 'ruim');
            }
        }
        $conf = max(0, min(100, $conf));
        $pdo->prepare("UPDATE diretoria_clube SET confianca = ?, ultima_acao = NOW() WHERE carreira_id = ?")->execute([$conf, $c['carreira_id']]);
        $espera = ESPERA;
    } else {
        $pdo->prepare("UPDATE diretoria_clube SET confianca = ? WHERE carreira_id = ?")->execute([$conf, $c['carreira_id']]);
    }

    $s = $pdo->prepare("SELECT saldo FROM equipes WHERE id = ?");
    $s->execute([$c['equipe_id']]);
    $saldo = (float) $s->fetchColumn();

    $s = $pdo->prepare("SELECT id, remetente, titulo, texto, tom, lida, DATE_FORMAT(criada_em, '%d/%m %H:%i') AS quando
FROM diretoria_msgs WHERE carreira_id = ? AND titulo <> '' ORDER BY id DESC LIMIT 40");
    $s->execute([$c['carreira_id']]);
    $msgs = array_map(function ($m) { $m['lida'] = (int) $m['lida']; return $m; }, $s->fetchAll());
    $naoLidas = count(array_filter($msgs, fn($m) => !$m['lida']));
    $pdo->commit();

    responder(['sucesso' => true, 'confianca' => $conf, 'saldo' => $saldo, 'espera' => $espera,
        'vmin' => VMIN, 'vmax' => VMAX, 'fator' => FATOR,
        'mensagens' => $msgs, 'nao_lidas' => $naoLidas, 'mensagem' => $resp,
        'veredito' => $veredito, 'valor' => $valor, 'chance' => $chance ?? null]);
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    erro($e->getMessage(), 409);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[diretoria] ' . $e->getMessage());
    erro('Erro interno: ' . $e->getMessage(), 500);}