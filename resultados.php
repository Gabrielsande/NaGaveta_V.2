<?php require __DIR__.'/inc/layout.php'; topo('Resultados','partidas.php'); ?>

<div class="card">
 <div class="row sp"><h3 id="rt">Resultados da rodada</h3><a class="btn y" href="partidas.php">▶ Próxima partida</a></div>
 <div id="rl"></div>
 <div class="row" style="margin-top:16px;flex-wrap:wrap"><a class="btn y" href="partidas.php">▶ Próxima partida</a><a class="btn d" href="classificacao.php">Ver classificação</a></div>
</div>
<script>
(async()=>{await header();const C=await carreira();if(!C||!C.temporada_id)return;
 const Q=new URLSearchParams(location.search),TP=parseInt(Q.get('temporada'))||C.temporada_id,TIPO=Q.get('tipo')||'liga';
 const P=(await api('agenda/listar.php',{query:{temporada_id:TP}})).partidas;
 const R=parseInt(new URLSearchParams(location.search).get('rodada'))||Math.max(...P.filter(p=>p.status==='FINALIZADA').map(p=>p.rodada),1);
 $('#rt').textContent=TIPO==='copa'?'Copa do Brasil · '+['16 avos de final','Oitavas de final','Quartas de final','Semifinal','Final'][R-1]:TIPO==='amistoso'?'Amistoso · Resultado':'Resultados · Rodada '+R;
 $('#rl').innerHTML=P.filter(p=>p.rodada===R).map(p=>{const eu=p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id;
  return `<div class="match${eu?' meu':''}" style="grid-template-columns:1fr auto 1fr"><span class="cell">${crest(p.sigla_casa,26)}<b>${esc(p.clube_casa)}</b></span><span class="sc">${p.gols_casa??'-'} x ${p.gols_fora??'-'}</span><span class="cell" style="justify-content:flex-end"><b>${esc(p.clube_fora)}</b>${crest(p.sigla_fora,26)}</span></div>`}).join('')||'<p class="mut">Sem jogos.</p>';
})();
</script>
<?php rodape();
