
<?php
// =====================================================
// DIRETORIA - NA GAVETA
// Dados reais da carreira ativa
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['usuario_id']) ||
    !is_numeric($_SESSION['usuario_id']) ||
    (int) $_SESSION['usuario_id'] <= 0
) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/inc/layout.php';

$usuarioId = (int) $_SESSION['usuario_id'];

function h($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function dinheiro($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function dataBR($data): string
{
    if (!$data) {
        return '—';
    }

    $timestamp = strtotime($data);

    return $timestamp ? date('d/m/Y', $timestamp) : '—';
}

function estadoObjetivo($estado): string
{
    $estados = [
        'ABERTO' => 'Em andamento',
        'CONCLUIDO' => 'Concluído',
        'FALHOU' => 'Não cumprido',
        'RESGATADO' => 'Recompensa resgatada'
    ];

    return $estados[$estado] ?? $estado;
}

function classeEstado($estado): string
{
    if ($estado === 'CONCLUIDO' || $estado === 'RESGATADO') {
        return 'bom';
    }

    if ($estado === 'FALHOU') {
        return 'ruim';
    }

    return 'neutro';
}

// =====================================================
// CARREIRA ATIVA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        c.id AS carreira_id,
        c.nome_save,
        e.id AS equipe_id,
        e.nome AS equipe,
        e.saldo,
        t.id AS temporada_id,
        t.numero,
        t.ano
    FROM carreiras c
    INNER JOIN equipes e ON e.id = c.equipe_id
    LEFT JOIN temporadas t ON t.carreira_id = c.id
    WHERE c.usuario_id = ?
      AND c.status = 'ATIVA'
    ORDER BY c.id DESC, t.numero DESC
    LIMIT 1
");

$stmt->execute([$usuarioId]);
$carreira = $stmt->fetch();

if (!$carreira) {
    topo('Diretoria', 'diretoria.php');
    echo '<div class="card"><h2>Nenhuma carreira ativa</h2>';
    echo '<p class="mut">Inicie ou carregue uma carreira para acessar a Diretoria.</p></div>';
    rodape();
    exit;
}

$carreiraId = (int) $carreira['carreira_id'];
$temporadaId = $carreira['temporada_id'] !== null
    ? (int) $carreira['temporada_id']
    : null;

// =====================================================
// DADOS DA DIRETORIA
// =====================================================

$stmt = $pdo->prepare("
    SELECT *
    FROM diretoria
    WHERE carreira_id = ?
    LIMIT 1
");

$stmt->execute([$carreiraId]);
$diretoria = $stmt->fetch();

if (!$diretoria) {
    topo('Diretoria', 'diretoria.php');
    echo '<div class="card">';
    echo '<h2>Diretoria não encontrada</h2>';
    echo '<p class="mut">Esta carreira ainda não possui um registro na tabela diretoria.</p>';
    echo '<p class="mut">Confira se o cadastro automático da Diretoria foi executado ao criar a carreira.</p>';
    echo '</div>';
    rodape();
    exit;
}

// =====================================================
// OBJETIVOS DA TEMPORADA
// =====================================================

$objetivos = [];

if ($temporadaId !== null) {
    $stmt = $pdo->prepare("
        SELECT
            id,
            codigo,
            titulo,
            meta,
            recompensa,
            estado
        FROM diretoria_objetivos
        WHERE carreira_id = ?
          AND temporada_id = ?
        ORDER BY id DESC
    ");

    $stmt->execute([$carreiraId, $temporadaId]);
    $objetivos = $stmt->fetchAll();
}

// =====================================================
// FINANÇAS DA DIRETORIA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        descricao,
        valor,
        criada_em
    FROM diretoria_financas
    WHERE carreira_id = ?
    ORDER BY criada_em DESC, id DESC
    LIMIT 30
");

$stmt->execute([$carreiraId]);
$financas = $stmt->fetchAll();

// =====================================================
// MENSAGENS DA DIRETORIA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        remetente,
        titulo,
        texto,
        tom,
        lida,
        criada_em
    FROM diretoria_mensagens
    WHERE carreira_id = ?
    ORDER BY criada_em DESC, id DESC
    LIMIT 50
");

$stmt->execute([$carreiraId]);
$mensagens = $stmt->fetchAll();

$mensagensNaoLidas = 0;

foreach ($mensagens as $mensagem) {
    if (!(int) $mensagem['lida']) {
        $mensagensNaoLidas++;
    }
}

// =====================================================
// INDICADORES
// =====================================================

$confianca = (int) $diretoria['confianca'];
$torcida = (int) $diretoria['torcida'];
$estrutura = (int) $diretoria['estrutura'];
$status = $diretoria['status'];

$totalObjetivos = count($objetivos);
$objetivosConcluidos = 0;

foreach ($objetivos as $objetivo) {
    if (
        $objetivo['estado'] === 'CONCLUIDO' ||
        $objetivo['estado'] === 'RESGATADO'
    ) {
        $objetivosConcluidos++;
    }
}

$metaPosicao = (int) ($diretoria['meta_posicao'] ?? 0);

topo('Diretoria', 'diretoria.php');
?>

<style>
.diretoria-wrap {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.dir-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.dir-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.dir-card {
    padding: 18px;
}

.dir-numero {
    font-size: 28px;
    font-weight: 900;
    margin-top: 8px;
}

.dir-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--b, #333);
    padding-bottom: 10px;
}

.dir-tab {
    border: 0;
    cursor: pointer;
    padding: 10px 14px;
    border-radius: 9px;
    background: transparent;
    color: inherit;
    font: inherit;
    opacity: .7;
}

.dir-tab.on {
    background: var(--hl, #d5a52a);
    color: #111;
    opacity: 1;
    font-weight: 800;
}

.dir-painel {
    display: none;
}

.dir-painel.on {
    display: block;
}

.dir-tabela {
    width: 100%;
    border-collapse: collapse;
}

.dir-tabela th,
.dir-tabela td {
    text-align: left;
    padding: 12px 10px;
    border-bottom: 1px solid var(--b, #333);
    vertical-align: top;
}

.dir-tabela th {
    opacity: .7;
    font-size: 12px;
    text-transform: uppercase;
}

.dir-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    background: rgba(150,150,150,.15);
}

.dir-status.bom {
    color: #20b879;
    background: rgba(32,184,121,.12);
}

.dir-status.ruim {
    color: #ef6868;
    background: rgba(239,104,104,.12);
}

.dir-status.neutro {
    color: #d6a83e;
    background: rgba(214,168,62,.12);
}

.dir-mensagem {
    padding: 16px;
    border-bottom: 1px solid var(--b, #333);
}

.dir-mensagem:last-child {
    border-bottom: 0;
}

.dir-mensagem h3 {
    margin: 0 0 7px;
}

.dir-mensagem p {
    line-height: 1.6;
}

.dir-mensagem.nova {
    border-left: 3px solid var(--hl, #d5a52a);
}

.dir-data {
    font-size: 12px;
    opacity: .65;
}

.dir-vazio {
    padding: 24px;
    text-align: center;
    opacity: .7;
}

.dir-barra {
    height: 8px;
    border-radius: 20px;
    background: rgba(150,150,150,.2);
    overflow: hidden;
    margin-top: 10px;
}

.dir-barra span {
    display: block;
    height: 100%;
    background: var(--hl, #d5a52a);
    border-radius: 20px;
}

.dir-reuniao-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

@media(max-width: 800px) {
    .dir-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dir-tabela {
        min-width: 600px;
    }

    .dir-tabela-wrap {
        overflow-x: auto;
    }
}

@media(max-width: 500px) {
    .dir-reuniao-grid {
        grid-template-columns: 1fr;
    }

    .dir-numero {
        font-size: 23px;
    }
}
</style>

<div class="diretoria-wrap">

    <div class="dir-intro">
        <div>
            <h2>DIRETORIA</h2>
            <p class="mut">
                Gestão e relacionamento com a presidência do clube.
            </p>
        </div>

        <div>
            <span class="dir-status <?= $status === 'ATIVA' ? 'bom' : 'ruim' ?>">
                <?= h($status) ?>
            </span>
        </div>
    </div>

    <div class="card">
        <strong><?= h($carreira['equipe']) ?></strong>
        <span class="mut"> · <?= h($carreira['nome_save'] ?: 'Modo carreira') ?></span>

        <?php if ($carreira['ano']): ?>
            <span class="mut">
                · Temporada <?= h($carreira['numero']) ?> de <?= h($carreira['ano']) ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="dir-grid">

        <div class="card dir-card">
            <span class="mut">Confiança da diretoria</span>
            <div class="dir-numero hl"><?= $confianca ?>%</div>
            <div class="dir-barra">
                <span style="width:<?= max(0, min(100, $confianca)) ?>%"></span>
            </div>
        </div>

        <div class="card dir-card">
            <span class="mut">Apoio da torcida</span>
            <div class="dir-numero"><?= $torcida ?>%</div>
            <div class="dir-barra">
                <span style="width:<?= max(0, min(100, $torcida)) ?>%"></span>
            </div>
        </div>

        <div class="card dir-card">
            <span class="mut">Objetivos concluídos</span>
            <div class="dir-numero">
                <?= $objetivosConcluidos ?>/<?= $totalObjetivos ?>
            </div>
            <div class="dir-barra">
                <span style="width:<?= $totalObjetivos ? ($objetivosConcluidos / $totalObjetivos) * 100 : 0 ?>%"></span>
            </div>
        </div>

        <div class="card dir-card">
            <span class="mut">Mensagens não lidas</span>
            <div class="dir-numero"><?= $mensagensNaoLidas ?></div>
        </div>

    </div>

    <div class="dir-tabs" id="dir-tabs">
        <button type="button" class="dir-tab on" data-tab="visao">Visão geral</button>
        <button type="button" class="dir-tab" data-tab="objetivos">Objetivos</button>
        <button type="button" class="dir-tab" data-tab="financas">Finanças</button>
        <button type="button" class="dir-tab" data-tab="mensagens">
            Mensagens
            <?php if ($mensagensNaoLidas > 0): ?>
                (<?= $mensagensNaoLidas ?>)
            <?php endif; ?>
        </button>
        <button type="button" class="dir-tab" data-tab="reunioes">Reuniões</button>
    </div>

    <!-- VISÃO GERAL -->
    <section class="dir-painel on" id="painel-visao">

        <div class="card">
            <h3>Painel da presidência</h3>

            <p>
                Clube: <strong><?= h($carreira['equipe']) ?></strong>
            </p>

            <p>
                Confiança atual:
                <strong><?= $confianca ?>%</strong>
            </p>

            <p>
                Apoio da torcida:
                <strong><?= $torcida ?>%</strong>
            </p>

            <p>
                Posição desejada pela diretoria:
                <strong>
                    <?= $metaPosicao > 0 ? 'Terminar entre os ' . $metaPosicao . ' primeiros' : 'Meta ainda não definida' ?>
                </strong>
            </p>

            <p>
                Nível de estrutura:
                <strong><?= $estrutura ?></strong>
            </p>

            <p>
                Situação do treinador:
                <span class="dir-status <?= $status === 'ATIVA' ? 'bom' : 'ruim' ?>">
                    <?= h($status) ?>
                </span>
            </p>
        </div>

        <div class="card" style="margin-top:16px">
            <h3>Últimas mensagens</h3>

            <?php if (!$mensagens): ?>
                <div class="dir-vazio">
                    A diretoria ainda não enviou mensagens.
                </div>
            <?php else: ?>

                <?php foreach (array_slice($mensagens, 0, 3) as $m): ?>
                    <div class="dir-mensagem <?= !(int) $m['lida'] ? 'nova' : '' ?>">
                        <h3><?= h($m['titulo']) ?></h3>
                        <p><?= nl2br(h($m['texto'])) ?></p>
                        <span class="dir-data">
                            <?= h($m['remetente']) ?> · <?= dataBR($m['criada_em']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

    </section>

    <!-- OBJETIVOS -->
    <section class="dir-painel" id="painel-objetivos">

        <div class="card">
            <h3>Objetivos da temporada</h3>

            <?php if (!$objetivos): ?>
                <div class="dir-vazio">
                    Nenhum objetivo cadastrado para esta temporada.
                </div>
            <?php else: ?>

                <div class="dir-tabela-wrap">
                    <table class="dir-tabela">
                        <thead>
                            <tr>
                                <th>Objetivo</th>
                                <th>Meta</th>
                                <th>Recompensa</th>
                                <th>Situação</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($objetivos as $o): ?>
                                <tr>
                                    <td>
                                        <strong><?= h($o['titulo']) ?></strong>
                                    </td>

                                    <td><?= h($o['meta']) ?></td>

                                    <td><?= dinheiro($o['recompensa']) ?></td>

                                    <td>
                                        <span class="dir-status <?= classeEstado($o['estado']) ?>">
                                            <?= h(estadoObjetivo($o['estado'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </div>

    </section>

    <!-- FINANÇAS -->
    <section class="dir-painel" id="painel-financas">

        <div class="card">
            <h3>Movimentações financeiras</h3>

            <?php if (!$financas): ?>
                <div class="dir-vazio">
                    Nenhuma movimentação financeira registrada pela diretoria.
                </div>
            <?php else: ?>

                <div class="dir-tabela-wrap">
                    <table class="dir-tabela">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Valor</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($financas as $f): ?>
                                <?php
                                $valor = (float) $f['valor'];
                                $classeValor = $valor >= 0 ? 'bom' : 'ruim';
                                $sinal = $valor > 0 ? '+' : '';
                                ?>

                                <tr>
                                    <td><?= dataBR($f['criada_em']) ?></td>
                                    <td><?= h($f['descricao']) ?></td>
                                    <td>
                                        <strong class="<?= $classeValor ?>">
                                            <?= $sinal . dinheiro($valor) ?>
                                        </strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </div>

    </section>

    <!-- MENSAGENS -->
    <section class="dir-painel" id="painel-mensagens">

        <div class="card">
            <h3>Caixa de mensagens da presidência</h3>

            <?php if (!$mensagens): ?>
                <div class="dir-vazio">
                    Você ainda não recebeu mensagens da diretoria.
                </div>
            <?php else: ?>

                <?php foreach ($mensagens as $m): ?>
                    <div class="dir-mensagem <?= !(int) $m['lida'] ? 'nova' : '' ?>">

                        <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                            <h3><?= h($m['titulo']) ?></h3>

                            <span class="dir-status <?= classeEstado(
                                $m['tom'] === 'bom' ? 'CONCLUIDO' :
                                ($m['tom'] === 'ruim' ? 'FALHOU' : 'ABERTO')
                            ) ?>">
                                <?= !(int) $m['lida'] ? 'Nova' : 'Lida' ?>
                            </span>
                        </div>

                        <p><?= nl2br(h($m['texto'])) ?></p>

                        <span class="dir-data">
                            <?= h($m['remetente']) ?> · <?= dataBR($m['criada_em']) ?>
                        </span>

                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

    </section>

    <!-- REUNIÕES -->
    <section class="dir-painel" id="painel-reunioes">

        <div class="card">
            <h3>Reuniões com a presidência</h3>

            <p class="mut">
                Esta área será usada para negociar recursos e melhorias diretamente com a diretoria.
            </p>

            <div class="dir-reuniao-grid">

                <div class="card">
                    <h3>Solicitar aumento no orçamento</h3>
                    <p class="mut">
                        Apresente à presidência um pedido de verba extra para o clube.
                    </p>
                    <span class="dir-status neutro">Disponível em breve</span>
                </div>

                <div class="card">
                    <h3>Verba para contratações</h3>
                    <p class="mut">
                        Solicite recursos para reforçar o elenco.
                    </p>
                    <span class="dir-status neutro">Disponível em breve</span>
                </div>

                <div class="card">
                    <h3>Negociar objetivos</h3>
                    <p class="mut">
                        Converse com a diretoria sobre as metas da temporada.
                    </p>
                    <span class="dir-status neutro">Disponível em breve</span>
                </div>

                <div class="card">
                    <h3>Melhorar a estrutura</h3>
                    <p class="mut">
                        Solicite investimentos na infraestrutura do clube.
                    </p>
                    <span class="dir-status neutro">Disponível em breve</span>
                </div>

            </div>
        </div>

    </section>

</div>

<script>
(function () {
    const abas = document.querySelectorAll('.dir-tab');
    const paineis = document.querySelectorAll('.dir-painel');

    abas.forEach(function (aba) {
        aba.addEventListener('click', function () {
            const destino = aba.dataset.tab;

            abas.forEach(function (item) {
                item.classList.toggle('on', item === aba);
            });

            paineis.forEach(function (painel) {
                painel.classList.toggle(
                    'on',
                    painel.id === 'painel-' + destino
                );
            });
        });
    });
})();
</script>

<?php rodape(); ?>
