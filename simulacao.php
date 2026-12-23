<?php require __DIR__.'/inc/layout.php'; topo('Simulação','simulacao.php'); ?>
<div class="grid g3" style="grid-template-columns:1.4fr 1fr">
 <div class="card"><div class="row sp"><h3 id="h">Simulação da Rodada</h3><span class="mut" id="cnt"></span></div><div id="l"></div></div>
 <div class="card"><h3>Classificação</h3><table><thead><tr><th>Time</th><th class="n">J</th><th class="n">SG</th><th class="n">Pts</th></tr></thead><tbody id="t"></tbody></table></div>
</div>
<div class="row" style="justify-content:flex-end;margin-top:16px"><button class="btn d" id="all">Simular rodada</button></div>
<script>
let P=[],R=1,C;
function draw(){const L=P.filter(p=>p.rodada===R),f=L.filter(p=>p.status==='FINALIZADA').length;
 $('#h').textContent='Simulação da Rodada '+R;$('#cnt').textContent=`${f} de ${L.length} simulados`;
 $('#l').innerHTML=L.map(p=>`<div class="match"><span class="cell">${crest(p.sigla_casa,24)}<b>${esc(p.clube_casa)}</b></span><span class="sc">${p.gols_casa??'-'} x ${p.gols_fora??'-'}</span><span class="cell" style="justify-content:flex-end"><b>${esc(p.clube_fora)}</b>${crest(p.sigla_fora,24)}</span>${p.status==='FINALIZADA'?'<span></span>':`<button class="btn d s" data-id="${p.id}">Sortear placar</button>`}</div>`).join('')}
async function rank(){const r=await api('ranking.php',{query:{temporada_id:C.temporada_id}});
 $('#t').innerHTML=r.ranking.map(t=>`<tr><td><span class="cell">${crest(t.sigla,20)}${esc(t.sigla||t.clube)}</span></td><td class="n">${t.jogos}</td><td class="n">${t.saldo_gols}</td><td class="n hl">${t.pontos}</td></tr>`).join('')}
async function sim(id){const d=await api('agenda/simular.php',{method:'POST',body:{id:+id}}).catch(e=>alert(e.message));
 if(d){Object.assign(P.find(p=>p.id==id),d.partida)}}
(async()=>{await header();C=await carreira();if(!C||!C.temporada_id)return;
 P=(await api('agenda/listar.php',{query:{temporada_id:C.temporada_id}})).partidas;
 const a=P.find(p=>p.status!=='FINALIZADA');R=a?a.rodada:Math.max(1,...P.map(p=>p.rodada));draw();rank()})();
$('#l').onclick=async e=>{if(!e.target.dataset.id)return;await sim(e.target.dataset.id);draw();rank()};
$('#all').onclick=async()=>{for(const p of P.filter(p=>p.rodada===R&&p.status!=='FINALIZADA'))await sim(p.id);draw();rank()};
</script>
<?php rodape();
