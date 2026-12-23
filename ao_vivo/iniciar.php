<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$partidaId = filter_var($dados['partida_id'] ?? null, FILTER_VALIDATE_INT);
if (!$partidaId || $partidaId < 1) erro('Partida inválida.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/sim.php'; // taticaClube()
require_once __DIR__ . '/../inc/copa.php';
require_once __DIR__ . '/../inc/estatisticas.php';

function avForca(PDO $pdo, int $clubeId, int $meuClube, int $equipeId): float {
    if ($clubeId === $meuClube) {
        $q=$pdo->prepare("SELECT IF(ej.posicao_campo LIKE CONCAT(j.posicao,'%'), j.forca, j.forca - IF(j.posicao = 'GOL' OR ej.posicao_campo LIKE 'GOL%', 30, 10)) FROM escalacao_jogadores ej JOIN escalacoes e ON e.id=ej.escalacao_id JOIN jogadores j ON j.id=ej.jogador_id WHERE e.equipe_id=? AND e.modo='CARREIRA' AND e.rodada_id IS NULL");
        $q->execute([$equipeId]); $v=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));
        if (!$v) { $q=$pdo->prepare('SELECT j.forca FROM elenco el JOIN jogadores j ON j.id=el.jogador_id WHERE el.equipe_id=? AND el.ativo=1 ORDER BY j.forca DESC LIMIT 11'); $q->execute([$equipeId]); $v=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN)); }
    } else { $q=$pdo->prepare('SELECT forca FROM jogadores WHERE clube_id=? AND ativo=1 ORDER BY forca DESC LIMIT 11'); $q->execute([$clubeId]); $v=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN)); }
    return $v ? array_sum(array_slice($v,0,11))/11 : 70.0;
}
function avGols(float $c,float $f,array $tc=[],array $tf=[]): array {
    $ac=(float)($tc['ataque']??1);$dc=(float)($tc['defesa']??1);$af=(float)($tf['ataque']??1);$df=(float)($tf['defesa']??1);
    $lc=max(.25,min(3.2,1.35*1.1*pow($c/max($f,1),3)*$ac/max($df,.5)));
    $lf=max(.25,min(3.2,1.35*pow($f/max($c,1),3)*$af/max($dc,.5)));
    $poisson=function($l){$lim=exp(-$l);$k=0;$p=1.0;do{$k++;$p*=mt_rand()/mt_getrandmax();}while($p>$lim);return $k-1;};
    return [$poisson($lc),$poisson($lf)];
}
try {
    $q=$pdo->prepare("SELECT ca.id,ca.temporada_id,ca.rodada,ca.clube_casa_id,ca.clube_fora_id,ca.gols_casa,ca.gols_fora,ca.status,ca.local_partida, t.carreira_id,c.usuario_id,c.clube_id meu_clube,c.equipe_id FROM calendario ca JOIN temporadas t ON t.id=ca.temporada_id JOIN carreiras c ON c.id=t.carreira_id WHERE ca.id=? AND c.usuario_id=? LIMIT 1");
    $q->execute([$partidaId,$usuarioId]); $mine=$q->fetch();
    if (!$mine) erro('Partida não encontrada para esta carreira.',404);
    if ($mine['status']==='FINALIZADA') erro('Esta partida já foi finalizada.',409);
    $temporada=(int)$mine['temporada_id']; $rodada=(int)$mine['rodada']; $meuClube=(int)$mine['meu_clube']; $equipe=(int)$mine['equipe_id'];
    $q=$pdo->prepare("SELECT ca.id,ca.rodada,ca.clube_casa_id,ca.clube_fora_id,ca.gols_casa,ca.gols_fora,ca.status,ca.local_partida,c1.nome clube_casa,c1.sigla sigla_casa,c2.nome clube_fora,c2.sigla sigla_fora FROM calendario ca JOIN clubes c1 ON c1.id=ca.clube_casa_id JOIN clubes c2 ON c2.id=ca.clube_fora_id WHERE ca.temporada_id=? AND ca.rodada=? ORDER BY ca.id");
    $q->execute([$temporada,$rodada]); $rows=$q->fetchAll();
    $partidas=[];
    foreach($rows as $r){
        $id=(int)$r['id']; $live=$r['status']!=='FINALIZADA'; $events=[]; $gc=$r['gols_casa']; $gf=$r['gols_fora'];
        if($live){
            [$gc,$gf]=avGols(avForca($pdo,(int)$r['clube_casa_id'],$meuClube,$equipe),avForca($pdo,(int)$r['clube_fora_id'],$meuClube,$equipe),taticaClube($pdo,(int)$r['clube_casa_id'],$meuClube,$equipe),taticaClube($pdo,(int)$r['clube_fora_id'],$meuClube,$equipe));
            // autores e assistentes vêm do XI (seu clube) ou dos melhores do clube (demais)
            $autores=[
                [(int)$r['clube_casa_id'],(int)$gc,sortearGols(elencoParaEventos($pdo,(int)$r['clube_casa_id'],$meuClube,$equipe),(int)$gc)],
                [(int)$r['clube_fora_id'],(int)$gf,sortearGols(elencoParaEventos($pdo,(int)$r['clube_fora_id'],$meuClube,$equipe),(int)$gf)],
            ];
            foreach($autores as [$clube,$qtd,$lista]){
                for($i=0;$i<$qtd;$i++){
                    $g=$lista[$i]??null; $jogador=$g['jogador']??'Jogador'; $assist=$g['assistente']??null;
                    $events[]=['clube_id'=>$clube,'tick'=>mt_rand(2,88),'tipo'=>'GOL','jogador'=>$jogador,'jogador_id'=>$g['jogador_id']??null,
                        'assistente'=>$assist,'assistente_id'=>$g['assistente_id']??null,
                        'texto'=>'GOOOOL! '.$jogador.' coloca a bola na rede!'.($assist?' Assistência de '.$assist.'.':'')];
                }
            }
            usort($events,fn($a,$b)=>$a['tick']<=>$b['tick']);
        }
        $partidas[]=[
            'id'=>$id,'rodada'=>$rodada,'status'=>$r['status'],'tem_eventos'=>$live,
            'eventos'=>$events,'gols_casa'=>$r['gols_casa']===null?null:(int)$r['gols_casa'],'gols_fora'=>$r['gols_fora']===null?null:(int)$r['gols_fora'],
            'clube_casa_id'=>(int)$r['clube_casa_id'],'clube_fora_id'=>(int)$r['clube_fora_id'],
            'clube_casa'=>$r['clube_casa'],'clube_fora'=>$r['clube_fora'],'sigla_casa'=>$r['sigla_casa'],'sigla_fora'=>$r['sigla_fora'],'local'=>$r['local_partida']
        ];
        if($id===$partidaId){$myScore=[$gc,$gf];}
    }
    // Base da tabela: resultados concluídos antes da rodada atual.
    $q=$pdo->prepare("SELECT cl.id clube_id,cl.nome clube,cl.sigla, SUM(CASE WHEN x.id IS NULL THEN 0 ELSE 1 END) j, SUM(CASE WHEN x.id IS NOT NULL AND ((x.clube_casa_id=cl.id AND x.gols_casa>x.gols_fora) OR (x.clube_fora_id=cl.id AND x.gols_fora>x.gols_casa)) THEN 1 ELSE 0 END) v, SUM(CASE WHEN x.id IS NOT NULL AND x.gols_casa=x.gols_fora THEN 1 ELSE 0 END) e, SUM(CASE WHEN x.id IS NOT NULL AND ((x.clube_casa_id=cl.id AND x.gols_casa<x.gols_fora) OR (x.clube_fora_id=cl.id AND x.gols_fora<x.gols_casa)) THEN 1 ELSE 0 END) d, SUM(CASE WHEN x.id IS NULL THEN 0 WHEN x.clube_casa_id=cl.id THEN x.gols_casa ELSE x.gols_fora END) gp, SUM(CASE WHEN x.id IS NULL THEN 0 WHEN x.clube_casa_id=cl.id THEN x.gols_fora ELSE x.gols_casa END) gc FROM clubes cl LEFT JOIN (SELECT ca.* FROM calendario ca WHERE ca.temporada_id=? AND ca.rodada<? AND ca.status='FINALIZADA') x ON (x.clube_casa_id=cl.id OR x.clube_fora_id=cl.id) WHERE cl.divisao=(SELECT divisao FROM clubes WHERE id=".(int)$meuClube.") GROUP BY cl.id,cl.nome,cl.sigla ORDER BY cl.nome");
    $q->execute([$temporada,$rodada]); $base=[];
    foreach($q->fetchAll() as $b){$j=(int)$b['j'];$v=(int)$b['v'];$e=(int)$b['e'];$base[]=['clube_id'=>(int)$b['clube_id'],'clube'=>$b['clube'],'sigla'=>$b['sigla'],'j'=>$j,'v'=>$v,'e'=>$e,'d'=>(int)$b['d'],'gp'=>(int)$b['gp'],'gc'=>(int)$b['gc'],'pts'=>$v*3+$e];}
    $tn=$pdo->prepare('SELECT numero FROM temporadas WHERE id=?'); $tn->execute([$temporada]); $num=(int)$tn->fetchColumn(); $isCopa=$num<0&&$num>-1000; $isAmist=$num<=-1000;
    $faseNome=$isCopa?copaNomeRodada($rodada):($isAmist?'Amistoso':null);
    iniciarSessao();
    $_SESSION['ao_vivo_'.$partidaId]=['temporada_id'=>$temporada,'rodada'=>$rodada,'meu_clube_id'=>$meuClube,'partida_id'=>$partidaId,'partidas'=>$partidas,'tabela_base'=>$base];
    // Armazena placares/eventos completos para o endpoint de finalização.
    $_SESSION['ao_vivo_'.$partidaId]['partidas']=$partidas;
    responder(['sucesso'=>true,'copa'=>$isCopa,'amistoso'=>$isAmist,'fase_nome'=>$faseNome,'temporada_id'=>$temporada,'minha_partida_id'=>$partidaId,'meu_clube_id'=>$meuClube,'rodada'=>$rodada,'acrescimos'=>[2,3],'total_ticks'=>95,'tabela_base'=>$base,'partidas'=>$partidas]);
} catch(Throwable $e){ error_log('[AO_VIVO iniciar] '.$e->getMessage()); erro('Falha ao preparar a partida. Confira o log do Apache/PHP.',500); }
