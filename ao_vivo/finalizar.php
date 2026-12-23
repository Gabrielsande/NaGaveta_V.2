<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId=exigirLogin(); $dados=lerEntrada();
$id=filter_var($dados['partida_id']??null,FILTER_VALIDATE_INT);
if(!$id||$id<1) erro('Partida inválida.');
require_once __DIR__ . '/../db.php'; require_once __DIR__ . '/../inc/copa.php'; require_once __DIR__ . '/../inc/elenco.php'; require_once __DIR__ . '/../inc/estatisticas.php'; iniciarSessao();
$key='ao_vivo_'.$id; $saved=$_SESSION[$key]??null;
if(!$saved||empty($saved['partidas'])) erro('A sessão da partida expirou. Volte às partidas e inicie novamente.',409);
$subs=[];
foreach((array)($dados['subs']??[]) as $s0){$t0=filter_var($s0['tick']??null,FILTER_VALIDATE_INT);$a0=filter_var($s0['sai']??null,FILTER_VALIDATE_INT);$b0=filter_var($s0['entra']??null,FILTER_VALIDATE_INT);if($t0!==false&&$a0&&$b0&&count($subs)<5)$subs[]=[$t0,$a0,$b0];}
if($subs){
    $q=$pdo->prepare("SELECT j.id,j.nome FROM elenco e JOIN jogadores j ON j.id=e.jogador_id JOIN carreiras ca ON ca.equipe_id=e.equipe_id WHERE ca.usuario_id=? AND ca.status='ATIVA' AND j.id IN (".implode(',',array_map('intval',array_column($subs,2))).")");
    $q->execute([$usuarioId]);$nomes=array_column($q->fetchAll(),'nome','id');
    foreach($saved['partidas'] as &$sp){
        if((int)$sp['id']!==$id)continue;
        foreach($subs as [$t0,$a0,$b0]){
            if(!isset($nomes[$b0]))continue;
            foreach($sp['eventos'] as &$ev){
                if((int)$ev['clube_id']!==(int)$saved['meu_clube_id']||(int)$ev['tick']<=$t0)continue;
                if((int)($ev['jogador_id']??0)===$a0){$ev['jogador_id']=$b0;$ev['jogador']=$nomes[$b0];}
                if((int)($ev['assistente_id']??0)===$a0){$ev['assistente_id']=$b0;$ev['assistente']=$nomes[$b0];}
            }
            unset($ev);
        }
    }
    unset($sp);
}
try{
    garantirTabelaEventos($pdo); // DDL fora da transação
    $pdo->beginTransaction();
    $q=$pdo->prepare("SELECT c.id FROM calendario c JOIN temporadas t ON t.id=c.temporada_id JOIN carreiras ca ON ca.id=t.carreira_id WHERE c.id=? AND ca.usuario_id=? FOR UPDATE");
    $q->execute([$id,$usuarioId]); if(!$q->fetch()) throw new RuntimeException('Partida não encontrada para esta carreira.');
    foreach($saved['partidas'] as $p){
        $gc=0;$gf=0;
        foreach($p['eventos'] as $ev) if($ev['tipo']==='GOL'){ if((int)$ev['clube_id']===(int)$p['clube_casa_id'])$gc++;else $gf++; }
        if($p['status']==='FINALIZADA') { $gc=(int)$p['gols_casa'];$gf=(int)$p['gols_fora']; }
        $u=$pdo->prepare("UPDATE calendario SET gols_casa=?,gols_fora=?,status='FINALIZADA' WHERE id=? AND temporada_id=?");
        $u->execute([$gc,$gf,(int)$p['id'],(int)$saved['temporada_id']]);
        if($p['status']!=='FINALIZADA') registrarEventosNarrados($pdo,(int)$p['id'],(int)$saved['temporada_id'],$p['eventos']);
    }
    $pdo->commit();
    // copa: resolve o confronto, abre a próxima fase e decide as fases sem o seu clube
    $isCopa=false;$isAmist=false;$faseNome=null;
    try{
        $q=$pdo->prepare('SELECT t.numero,t.carreira_id,c.clube_id,c.equipe_id FROM temporadas t JOIN carreiras c ON c.id=t.carreira_id WHERE t.id=?');
        $q->execute([(int)$saved['temporada_id']]); $tt=$q->fetch();
        if($tt&&(int)$tt['numero']>0){try{gerarPropostasRodada($pdo,(int)$tt['equipe_id']);}catch(Throwable $e2){error_log('[propostas] '.$e2->getMessage());}}
        if($tt&&(int)$tt['numero']<=-1000){$isAmist=true;$faseNome='Amistoso';}
        elseif($tt&&(int)$tt['numero']<0){
            $isCopa=true;$faseNome=copaNomeRodada((int)$saved['rodada']);
            $q=$pdo->prepare('SELECT id FROM temporadas WHERE carreira_id=? AND numero=?'); $q->execute([$tt['carreira_id'],-((int)$tt['numero'])]);
            $ligaId=(int)$q->fetchColumn();
            $pdo->beginTransaction();
            copaSincronizar($pdo,$ligaId,(int)$tt['carreira_id'],(int)$tt['clube_id'],(int)$tt['equipe_id'],false);
            $pdo->commit();
        }
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('[AO_VIVO copa] '.$e->getMessage());}
    foreach($saved['partidas'] as &$p){$gc=0;$gf=0;foreach($p['eventos'] as $ev)if($ev['tipo']==='GOL'){if((int)$ev['clube_id']===(int)$p['clube_casa_id'])$gc++;else $gf++;}$p['gols_casa']=$p['status']==='FINALIZADA'?(int)$p['gols_casa']:$gc;$p['gols_fora']=$p['status']==='FINALIZADA'?(int)$p['gols_fora']:$gf;$p['status']='FINALIZADA';$p['tem_eventos']=false;}
    unset($p); $out=['sucesso'=>true,'copa'=>$isCopa,'amistoso'=>$isAmist,'fase_nome'=>$faseNome,'temporada_id'=>(int)$saved['temporada_id'],'minha_partida_id'=>(int)$id,'meu_clube_id'=>(int)$saved['meu_clube_id'],'rodada'=>(int)$saved['rodada'],'acrescimos'=>[2,3],'total_ticks'=>95,'tabela_base'=>$saved['tabela_base']??[],'partidas'=>$saved['partidas']];
    unset($_SESSION[$key]); responder($out);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('[AO_VIVO finalizar] '.$e->getMessage());erro('Não foi possível salvar o resultado. '.$e->getMessage(),500);}
