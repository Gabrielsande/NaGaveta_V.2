<?php require __DIR__.'/inc/layout.php'; topo('Partidas','partidas.php'); ?>

<!-- Jogo do meu time, em destaque -->
<div class="card jogo-hero" id="hero"><span class="mut">Carregando sua partida...</span></div>

<style>
.bk-rolagem{overflow-x:auto;padding-bottom:8px}
.bk{display:flex;gap:16px;min-width:840px}
.bk-col{flex:1;display:flex;flex-direction:column;min-width:0}
.bk-col h4{margin:8px 0;text-align:center;color:var(--mut);font-size:12px}
.bk-col h4 small{display:block;font-weight:400;font-size:10px;min-height:2.6em}
.cam{list-style:none;margin:14px 0 0;padding:0}
.cam li{display:grid;grid-template-columns:130px 100px 1fr auto;gap:10px;align-items:center;padding:8px;border-top:1px solid var(--bd)}
.cam li.atual{border-left:3px solid var(--y)}
.cam li.fora{opacity:.5}
@media(max-width:600px){.cam li{grid-template-columns:1fr auto;gap:2px 10px}}
.bk-jogos{display:flex;flex-direction:column;height:calc(var(--linhas) * 58px)}
.bk-c{flex:1;display:flex;flex-direction:column;justify-content:center;position:relative}
.bk-j{background:var(--card2);border:1px solid var(--bd);border-radius:6px;padding:2px 5px}
.bk-t{display:flex;align-items:center;gap:4px;height:22px;font-size:11px;font-weight:700;white-space:nowrap}
.bk-t b{margin-left:auto}
.bk-t svg{flex:none}
.bk-t.venceu{color:var(--g)}
.bk-t.caiu{opacity:.45}
.bk-t.meu span{color:var(--y)}
.bk-t.vazio{color:var(--mut);font-weight:400}
.bk-t.vazio i{width:18px;height:18px;border-radius:50%;border:1px dashed var(--bd);flex:none}
/* linhas que ligam os jogos à fase seguinte */
.bk-col.e .bk-c::after,.bk-col.d .bk-c::before,.bk-col.e+.bk-col.e .bk-c::before,.bk-col.d:not(:last-child) .bk-c::after,.bk-col.f .bk-c::before,.bk-col.f .bk-c::after{content:"";position:absolute;top:50%;width:8px;border-top:2px solid #a16207}
.bk-col.e .bk-c::after,.bk-col.d:not(:last-child) .bk-c::after,.bk-col.f .bk-c::after{left:100%}
.bk-col.e+.bk-col.e .bk-c::before,.bk-col.d .bk-c::before,.bk-col.f .bk-c::before{right:100%}
.bk-col.d:not(:last-child) .bk-c::after{left:100%;right:auto}
.bk-col.e:not(.um) .bk-c:nth-child(odd)::after{height:50%;border-right:2px solid #a16207}
.bk-col.e:not(.um) .bk-c:nth-child(even)::after{top:0;height:50%;border-top:0;border-bottom:2px solid #a16207;border-right:2px solid #a16207}
.bk-col.d:not(.um) .bk-c:nth-child(odd)::before{height:50%;border-left:2px solid #a16207}
.bk-col.d:not(.um) .bk-c:nth-child(even)::before{top:0;height:50%;border-top:0;border-bottom:2px solid #a16207;border-left:2px solid #a16207}
.bk-col.f .bk-j{border-color:var(--y)}
.bk-camp{position:absolute;top:calc(50% + 34px);left:0;right:0;text-align:center;color:var(--y);font-weight:900}
/* visual de chaveamento (só escudos) */
:is(#cp,#st-l) .bk-rolagem{margin-top:10px;padding:14px;border-radius:14px;background:linear-gradient(160deg,#1d4ed8,#1e3a8a)}
:is(#cp,#st-l) .bk-rolagem::before{content:"CHAVEAMENTO";display:block;text-align:center;color:#fff;font-size:30px;font-weight:900;letter-spacing:2px}
:is(#cp,#st-l) .bk{min-width:860px}
:is(#cp,#st-l) .bk-jogos{height:calc(var(--linhas) * 72px)}
:is(#cp,#st-l) .bk-col h4{color:#dbeafe}
:is(#cp,#st-l) .bk-j{background:none;border:0;padding:0}
:is(#cp,#st-l) .bk-t{height:30px;margin:2px 0;padding:0 6px;justify-content:center;background:#0b1b5c;border:1px solid #ffffff33;border-radius:6px;color:#fff}
:is(#cp,#st-l) .bk-t svg{width:24px;height:27px}
:is(#cp,#st-l) .bk-t span,:is(#cp,#st-l) .bk-t i{display:none}
:is(#cp,#st-l) .bk-t b{margin:0 0 0 4px}
:is(#cp,#st-l) .bk-t.venceu{border-color:#4ade80}
:is(#cp,#st-l) .bk-t.meu{border:2px solid var(--y)}
:is(#cp,#st-l) .bk-c::before,:is(#cp,#st-l) .bk-c::after{border-color:#ffffffaa!important}

/* Copa do Brasil: chaveamento completo e interativo */
#cp .bk-rolagem{background:radial-gradient(circle at 50% 45%,#254fc4 0,#173b9a 48%,#10296d 100%);border:1px solid #ffffff22;box-shadow:0 14px 35px #071a4a55}
#cp .bk-rolagem::before{content:"COPA DO BRASIL · CHAVEAMENTO";font-size:clamp(18px,3vw,29px);padding:8px 0 16px;text-shadow:0 3px 12px #06143c}
#cp .bk{min-width:1120px;gap:8px;align-items:stretch}
#cp .bk-col{min-width:118px}
#cp .bk-col h4{font-size:12px;letter-spacing:.5px;text-transform:uppercase;color:#dbeafe}
#cp .bk-col h4 small{color:#bfdbfe}
#cp .bk-jogos{height:calc(var(--linhas) * 76px);min-height:76px}
#cp .bk-c{min-height:72px}
#cp .bk-j{position:relative;background:#0b1b50aa;border:1px solid #ffffff38;border-radius:9px;padding:5px;cursor:pointer;transition:transform .2s,border-color .2s,background .2s;box-shadow:0 4px 12px #06143c44}
#cp .bk-j:hover{transform:scale(1.035);border-color:#facc15;background:#10286c}
#cp .bk-t{justify-content:flex-start;height:27px;margin:2px 0;padding:0 5px;background:#10265f;border:1px solid #ffffff20;border-radius:5px;font-size:10px}
#cp .bk-t svg{width:21px;height:23px}
#cp .bk-t span{display:block;overflow:hidden;text-overflow:ellipsis;max-width:66px;font-size:10px}
#cp .bk-t b{margin-left:auto;font-size:11px}
#cp .bk-t.vazio{justify-content:flex-start;color:#bfdbfe;background:#ffffff0b;border-style:dashed}
#cp .bk-t.vazio span{display:block;max-width:100%;font-size:9px}
#cp .bk-t.vazio i{display:block;width:14px;height:14px;border:1px dashed #bfdbfe;border-radius:50%;flex:none}
#cp .bk-t.caiu{opacity:.43;filter:grayscale(1)}
#cp .bk-t.venceu{background:#14532d;border-color:#4ade80;color:#dcfce7}
#cp .bk-t.meu{outline:2px solid #facc15;outline-offset:1px}
#cp .bk-t.bk-direto{border-color:#93c5fd;background:#1e40af;color:#eff6ff}
#cp .bk-t.bk-direto b{font-size:9px;color:#bfdbfe}
@keyframes copaAvancaEsq{0%{opacity:.2;transform:translateX(-18px) scale(.82);filter:brightness(1.8)}55%{opacity:1;transform:translateX(15px) scale(1.12);box-shadow:0 0 20px #4ade80}100%{transform:translateX(0) scale(1);box-shadow:0 0 8px #4ade8066}}
@keyframes copaAvancaDir{0%{opacity:.2;transform:translateX(18px) scale(.82);filter:brightness(1.8)}55%{opacity:1;transform:translateX(-15px) scale(1.12);box-shadow:0 0 20px #4ade80}100%{transform:translateX(0) scale(1);box-shadow:0 0 8px #4ade8066}}
#cp .bk-t.copa-avanca-e{animation:copaAvancaEsq .9s cubic-bezier(.2,.8,.2,1) both}
#cp .bk-t.copa-avanca-d{animation:copaAvancaDir .9s cubic-bezier(.2,.8,.2,1) both}
#cp .bk-col.f{min-width:150px}
#cp .bk-col.f .bk-j{border:2px solid #facc15;background:linear-gradient(145deg,#713f12,#172554)}
#cp .bk-camp{position:static;margin-top:5px;font-size:10px}
#cp .bk-col.e .bk-c::after,#cp .bk-col.d .bk-c::before,#cp .bk-col.e+.bk-col.e .bk-c::before,#cp .bk-col.d:not(:last-child) .bk-c::after,#cp .bk-col.f .bk-c::before,#cp .bk-col.f .bk-c::after{border-color:#facc15!important}
.copa-resumo{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0}
.copa-chip{padding:7px 11px;border-radius:20px;background:#ffffff12;border:1px solid #ffffff20;font-size:12px;color:var(--tx)}
.copa-chip strong{color:var(--y)}
#copa-modal{position:fixed;inset:0;z-index:1000;background:#020617cc;display:grid;place-items:center;padding:16px}
#copa-modal .cm-box{width:min(520px,100%);background:var(--card);border:1px solid var(--bd);border-radius:16px;padding:20px;box-shadow:0 20px 70px #0009}
#copa-modal .cm-times{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;text-align:center;margin:18px 0}
#copa-modal .cm-time{display:grid;justify-items:center;gap:7px;font-weight:800}
#copa-modal .cm-time svg{width:54px;height:58px}
#copa-modal .cm-placar{font-size:24px;font-weight:900}
#copa-modal .cm-linha{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-top:1px solid var(--bd);font-size:13px}
#sorteio{background:radial-gradient(circle at 50% 15%,#1d4ed8,#07143d 70%)!important}
#sorteio #st-l{max-width:1400px}
#sorteio .bk-j{border-color:#ffffff55}
#sorteio .bk-t{transition:opacity .28s,transform .28s,box-shadow .28s}
#sorteio .bk-t.st-time-oculto{opacity:0;transform:translateY(9px) scale(.78)}
#sorteio .bk-t.st-time-visivel{opacity:1;transform:none;box-shadow:0 0 12px #facc1588}
@media(max-width:650px){#cp .bk{min-width:1050px}#cp .bk-rolagem{padding:10px}}
</style>
<div class="card" style="margin-top:16px;min-width:0"><div class="row sp"><h3>Copa do Brasil</h3><span id="cs"></span></div><div id="cp"><p class="mut">Carregando chaveamento...</p></div></div>

<div class="grid g2" style="margin-top:16px">
 <div class="card"><div class="row sp"><h3>Brasileirão</h3><div class="row"><button class="btn d s" id="pv">◀</button><b id="rn"></b><button class="btn d s" id="nx">▶</button></div></div><div id="l"></div></div></div>
<script>
let P=[],R=1,MAX=1,TID,C,CP=null,AM=null,DT=[];
const FS=[['PRIMEIRA','16 avos de final',16],['OITAVAS','Oitavas de final',8],['QUARTAS','Quartas de final',4],['SEMIFINAL','Semifinal',2],['FINAL','Final',1]];

/* ---------- Copa do Brasil: chaveamento geral, sorteio e detalhes ---------- */
async function copa(){
 let d;try{d=await api('copa/listar.php',{query:{temporada_id:TID}})}catch(e){$('#cp').innerHTML=`<p class="mut">Erro ao carregar a Copa: ${esc(e.message)}</p>`;return}
 CP=d.proxima;DT=d.datas||[];hero();
 if(d.sorteio_em){$('#cs').innerHTML='';$('#cp').innerHTML=`<p class="mut">A Copa começa no meio da temporada. O sorteio acontece perto de ${esc(d.sorteio_em.slice(0,10).split('-').reverse().join('/'))}.</p>`;return}
 const conf=d.confrontos||[],copa=d.copa||{};window.COPA_CONFRONTOS=conf;window.COPA_TOTAL=Number(d.participantes_total||0);window.COPA_ISENTOS=d.isentos||[];
 const atual=conf.find(c=>c.status!=='FINALIZADO');
 const chaveClassificados='copa_classificados_'+copa.id;let anteriores=null;try{const raw=localStorage.getItem(chaveClassificados);anteriores=raw?JSON.parse(raw):null}catch(e){}
 const classificados=conf.filter(c=>c.status==='FINALIZADO'&&c.vencedor_id).map(c=>`${c.fase}:${c.jogo}:${c.vencedor_id}`);window.COPA_NOVOS=anteriores===null?[]:classificados.filter(chave=>!anteriores.includes(chave));try{localStorage.setItem(chaveClassificados,JSON.stringify(classificados))}catch(e){}
 $('#cs').innerHTML=atual?`<span class="mut">${esc(nomeFase(atual.fase))}</span>`:(copa.status==='FINALIZADA'?'<span class="mut">Encerrada</span>':'<span class="mut">Aguardando confrontos</span>');
 const totalClubes=window.COPA_TOTAL||(conf.length?conf.filter(c=>c.fase===conf[0].fase).length*2:0);
 const finalizados=conf.filter(c=>c.status==='FINALIZADO').length;
 const campeao=conf.find(c=>c.fase==='FINAL'&&c.status==='FINALIZADO');const nomeCampeao=campeao?(campeao.vencedor_id===campeao.clube_casa_id?campeao.clube_casa:campeao.clube_fora):'';
 $('#cp').innerHTML=`<div class="copa-resumo"><span class="copa-chip"><strong>${totalClubes||'—'}</strong> clubes no chaveamento</span><span class="copa-chip"><strong>${finalizados}</strong> confrontos concluídos</span><span class="copa-chip"><strong>${conf.length-finalizados}</strong> pendentes</span>${copa.status==='FINALIZADA'?`<span class="copa-chip">🏆 <strong>${esc(nomeCampeao||'Campeão definido')}</strong></span>`:''}</div>${chave(conf,copa.campeao_id)}${caminho(conf)}`;
 const first=conf.length?conf.filter(c=>c.fase===conf[0].fase):[];
 if(first.length){$('#cs').insertAdjacentHTML('beforeend',' <button class="btn d s" id="vs">▶ Ver sorteio</button>');$('#vs').onclick=()=>sorteio(conf)}
 const k='sorteio_v2_'+copa.id;
 let visto=true;try{visto=!!localStorage.getItem(k);if(!visto)localStorage.setItem(k,'1')}catch(e){}
 if(!visto&&first.every(c=>c.status!=='FINALIZADO'))sorteio(conf);
}
const nomeFase=f=>(Number(window.COPA_TOTAL)===12&&f==='PRIMEIRA'?'Fase preliminar':({'PRIMEIRA':'16 avos de final','OITAVAS':'Oitavas de final','QUARTAS':'Quartas de final','SEMIFINAL':'Semifinal','FINAL':'Final'}[f]||f));
const dia=s=>s?s.slice(8,10)+'/'+s.slice(5,7):'';
const datasFase=f=>{const i=FS.findIndex(x=>x[0]===f);return f==='FINAL'?dia(DT[8]):[dia(DT[i*2]),dia(DT[i*2+1])].filter(Boolean).join(' e ')};

function caminho(conf){
 const me=C.clube_id,tem=c=>c&&(c.clube_casa_id===me||c.clube_fora_id===me),formato12=Number(window.COPA_TOTAL)===12;
 const fases=formato12?['PRIMEIRA','QUARTAS','SEMIFINAL','FINAL']:FS.map(x=>x[0]).slice(Math.max(0,FS.findIndex(x=>conf.some(c=>c.fase===x[0]))));
 const L=fases.map(f=>conf.filter(c=>c.fase===f)),jPartida=L[0]?.findIndex(tem)??-1,isentoIndex=formato12?(window.COPA_ISENTOS||[]).findIndex(b=>Number(b.id)===Number(me)):-1,j=jPartida>=0?jPartida:isentoIndex;let fora=false,atual=false;
 const linhas=fases.map((f,k)=>{
  let texto='A definir',res='',cls='';
  const idx=formato12?(k===0?j:k===1?j:Math.floor(j/Math.pow(2,k-1))):(j>>k);
  if(fora){texto='Você não chegou a esta fase';cls='fora'}
  else if(formato12&&k===0&&jPartida<0&&isentoIndex>=0){texto='Classificado diretamente para as quartas de final';res='Vaga direta';}
  else if(j>=0){const c=L[k]?.[idx];
   if(c&&tem(c)){const casa=c.clube_casa_id===me,adv=casa?'fora':'casa';texto=`<span class="cell">${crest(c['sigla_'+adv],20)}<b>${esc(c['clube_'+adv])}</b></span>`;
    if(c.vencedor_id){const l=casa?'casa':'fora',passou=c.vencedor_id===me,pen=c['penaltis_'+l]!=null?` (pên. ${c['penaltis_'+l]} x ${c['penaltis_'+adv]})`:'';res=`${passou?(f==='FINAL'?'Campeão':'Classificado'):(f==='FINAL'?'Vice':'Eliminado')} ${c['gols_'+l]??'-'} x ${c['gols_'+adv]??'-'}${pen}`;fora=!passou}
    else if(!atual){atual=true;cls='atual';res='Confronto pendente'}
   }else if(formato12&&k===1){if(jPartida>=0){const b=(window.COPA_ISENTOS||[])[j];texto=b?`Possível adversário: ${esc(b.nome)} (vaga direta)`:'Aguardando definição da fase preliminar';}else{texto=`Possível adversário: vencedor da fase preliminar ${j+1}`;}}
   else{const prevIndex=formato12?(k===2?idx*2+((j%2)^1):k===3?1:0):((j>>(k-1))^1);const r=k?L[k-1]?.[prevIndex]:null;texto=!r?'A definir':r.vencedor_id?`Pode enfrentar ${esc(r.vencedor_id===r.clube_casa_id?r.clube_casa:r.clube_fora)}`:`Vencedor de ${esc(r.clube_casa)} x ${esc(r.clube_fora)}`}
  }else if(conf.length){texto='A definir'}
  return `<li class="${cls}"><b>${esc(nomeFase(f))}</b><span class="mut">${datasFase(f)}</span><span>${texto}</span><span class="mut">${res}</span></li>`
 });
 return `<details class="copa-caminho" style="margin-top:14px"><summary style="cursor:pointer;font-weight:800">Ver somente o caminho do meu clube</summary><ol class="cam">${linhas.join('')}</ol></details>`
}

/* Monta todos os espaços da chave desde a primeira fase até a final.
   Os índices seguem a ordem real dos confrontos: vencedores 1+2, 3+4 etc. */
function chave(conf,campeao){
 const ini=FS.findIndex(x=>conf.some(c=>c.fase===x[0]));if(ini<0)return '<p class="mut">Chaveamento ainda não sorteado.</p>';
 const formato12=Number(window.COPA_TOTAL)===12;
 const fases=formato12?['PRIMEIRA','QUARTAS','SEMIFINAL','FINAL']:FS.slice(ini).map(x=>x[0]);
 const primeira=conf.filter(c=>c.fase===fases[0]).length;if(!primeira)return '<p class="mut">Aguardando sorteio dos confrontos.</p>';
 const mapa=new Map(conf.map(c=>[`${c.fase}:${Number(c.jogo)}`,c]));
 const isentos=window.COPA_ISENTOS||[];
 const vencedor=(fase,jogo)=>{const c=mapa.get(`${fase}:${jogo}`);if(!c||!c.vencedor_id)return null;return c.vencedor_id===c.clube_casa_id?{id:c.clube_casa_id,nome:c.clube_casa,sigla:c.sigla_casa}:{id:c.clube_fora_id,nome:c.clube_fora,sigla:c.sigla_fora}};
 const qtdJogos=k=>formato12?[4,4,2,1][k]||1:Math.max(1,Math.floor(primeira/Math.pow(2,k)));
 const slot=(k,j,l,lado)=>{
  const fase=fases[k],c=mapa.get(`${fase}:${j}`);let team=null,rotulo='A definir',direto=false;
  if(c){const id=c['clube_'+l+'_id'];team={id,nome:c['clube_'+l],sigla:c['sigla_'+l]};}
  else if(formato12&&k===1){
   if(l==='casa'){team=vencedor('PRIMEIRA',j);rotulo=team?.nome||`Vencedor preliminar ${j}`;}
   else{const b=isentos[j-1];if(b){team={id:Number(b.id),nome:b.nome,sigla:b.sigla};direto=true;}else rotulo='Vaga direta';}
  }else if(k>0){const prev=fases[k-1],prevJ=l==='casa'?(j*2-1):(j*2);team=vencedor(prev,prevJ);rotulo=team?.nome||`Vencedor do jogo ${prevJ}`;}
  const id=team?.id,score=c?.['gols_'+l],pen=c?.['penaltis_'+l],win=!!c&&c.vencedor_id===id,loss=!!c&&!!c.vencedor_id&&!win,novo=win&&(window.COPA_NOVOS||[]).includes(`${fase}:${j}:${id}`);
  return `<div class="bk-t${win?' venceu':loss?' caiu':''}${id===C.clube_id?' meu':''}${!team?' vazio':''}${direto?' bk-direto':''}${novo?(lado==='e'?' copa-avanca-e':' copa-avanca-d'):''}" title="${esc(direto?'Classificado diretamente para as quartas':team?.nome||rotulo)}">${team?crest(team.sigla,18):'<i></i>'}<span>${esc(team?.nome||rotulo)}</span><b>${score??(direto?'D': '')}${pen!=null?` <small>(${pen})</small>`:''}</b></div>`;
 };
 const card=(k,j,lado)=>{const fase=fases[k],c=mapa.get(`${fase}:${j}`);return `<div class="bk-c"><div class="bk-j" data-copa-jogo="${c?.id||''}" data-copa-stage="${k}" role="${c?'button':'group'}" ${c?'tabindex="0"':''} title="${c?'Clique para ver os detalhes':'Confronto ainda não definido'}">${slot(k,j,'casa',lado)}${slot(k,j,'fora',lado)}${c?.vencedor_id?`<div class="bk-camp">✓ ${esc(c.vencedor_id===c.clube_casa_id?c.clube_casa:c.clube_fora)}</div>`:''}</div></div>`};
 const col=(k,lado)=>{const fase=fases[k],q=qtdJogos(k),met=Math.max(1,Math.floor(q/2));let indices=[];if(fase==='FINAL')indices=[1];else if(lado==='e')for(let j=1;j<=met;j++)indices.push(j);else for(let j=q;j>met;j--)indices.push(j);
  return `<div class="bk-col ${lado}${fase==='FINAL'?' f um':''}"><h4>${esc(fase==='PRIMEIRA'&&formato12?'Fase preliminar':nomeFase(fase))}<small>${datasFase(fase)||'Confrontos'}</small></h4><div class="bk-jogos">${indices.map(j=>card(k,j,lado)).join('')}</div></div>`};
 const colunas=[];for(let k=0;k<fases.length-1;k++)colunas.push(col(k,'e'));colunas.push(col(fases.length-1,'f'));for(let k=fases.length-2;k>=0;k--)colunas.push(col(k,'d'));
 return `<div class="bk-rolagem"><div class="bk" style="--linhas:${Math.max(2,primeira/2)}">${colunas.join('')}</div></div>`;
}

function abrirDetalheCopa(id){const c=(window.COPA_CONFRONTOS||[]).find(x=>Number(x.id)===Number(id));if(!c)return;
 const time=(lado)=>`<div class="cm-time">${crest(c['sigla_'+lado],54)}<span>${esc(c['clube_'+lado])}</span></div>`;
 const ida=c.ida_gols_casa!=null?`${c.ida_gols_casa} x ${c.ida_gols_fora}`:'Aguardando';
 const volta=c.volta_gols_casa!=null?`${c.volta_gols_casa} x ${c.volta_gols_fora}`:(c.fase==='FINAL'?'Jogo único':'Aguardando');
 const agregado=c.gols_casa!=null?`${c.gols_casa} x ${c.gols_fora}`:'A definir';
 const nomeV=c.vencedor_id?(c.vencedor_id===c.clube_casa_id?c.clube_casa:c.clube_fora):null;const aoVivo=c.ida_status==='EM_ANDAMENTO'||c.volta_status==='EM_ANDAMENTO';
 const modal=document.createElement('div');modal.id='copa-modal';modal.innerHTML=`<div class="cm-box"><div class="row sp"><b>${esc(nomeFase(c.fase))} · Jogo ${c.jogo}</b><button class="btn d s" id="cm-fechar">✕</button></div><div class="cm-times">${time('casa')}<span class="cm-placar">${c.status==='FINALIZADO'?agregado:'VS'}</span>${time('fora')}</div><div class="cm-linha"><span>${c.fase==='FINAL'?'Jogo único':'Jogo de ida'}</span><b>${ida}</b></div>${c.fase!=='FINAL'?`<div class="cm-linha"><span>Jogo de volta</span><b>${volta}</b></div>`:''}<div class="cm-linha"><span>Agregado</span><b>${agregado}</b></div><div class="cm-linha"><span>Situação</span><b>${aoVivo?'🔴 Ao vivo':c.status==='FINALIZADO'?'Finalizado':'Agendado'}</b></div>${c.penaltis_casa!=null?`<div class="cm-linha"><span>Pênaltis</span><b>${c.penaltis_casa} x ${c.penaltis_fora}</b></div>`:''}${nomeV?`<div class="cm-linha"><span>Classificado</span><b style="color:var(--g)">${esc(nomeV)}</b></div>`:''}<p class="mut" style="margin-top:14px;font-size:12px">Os placares são consultados dos jogos registrados na temporada da Copa.</p></div>`;
 document.body.appendChild(modal);modal.querySelector('#cm-fechar').onclick=()=>modal.remove();modal.onclick=e=>{if(e.target===modal)modal.remove()};
}
document.addEventListener('click',e=>{const el=e.target.closest('[data-copa-jogo]');if(el?.dataset.copaJogo)abrirDetalheCopa(el.dataset.copaJogo)});
document.addEventListener('keydown',e=>{if((e.key==='Enter'||e.key===' ')&&e.target.matches('[data-copa-jogo]')){e.preventDefault();abrirDetalheCopa(e.target.dataset.copaJogo)}});

/* Sorteio animado: abre o chaveamento completo e revela cada confronto em sequência. */
function sorteio(conf){
 const old=$('#sorteio');if(old)old.remove();const o=document.createElement('div');o.id='sorteio';
 o.innerHTML=`<style>#sorteio{position:fixed;inset:0;z-index:999;overflow:auto;padding:20px;text-align:center;color:#fff}#sorteio h2{color:#facc15;font-size:clamp(22px,4vw,38px);letter-spacing:1px}#st-bola{font-size:42px;animation:st-gira .7s linear infinite}@keyframes st-gira{to{transform:rotate(360deg)}}#st-l{margin:16px auto;text-align:left}#st-progresso{max-width:520px;margin:12px auto;background:#ffffff25;border-radius:20px;height:7px;overflow:hidden}#st-progresso span{display:block;height:100%;width:0;background:#facc15;transition:width .3s}</style><h2>SORTEIO DA COPA DO BRASIL</h2><p id="st-sub">Preparando os confrontos oficiais...</p><div id="st-bola">⚽</div><div id="st-progresso"><span></span></div><div id="st-l"></div><button class="btn y" id="st-b">Pular animação</button>`;
 document.body.appendChild(o);$('#st-l').innerHTML=chave(conf,null);
 const cards=$$('#st-l .bk-j');
 const firstPhase=conf.length?conf.filter(c=>c.fase===conf[0].fase):[];
 const reveal=$$('#st-l .bk-t').sort((a,b)=>Number(a.closest('.bk-j')?.dataset.copaStage)-Number(b.closest('.bk-j')?.dataset.copaStage));
 reveal.forEach(el=>el.classList.add('st-time-oculto'));
 let i=0,t=null,done=false;const progress=()=>{const bar=$('#st-progresso span');if(bar)bar.style.width=(reveal.length?i/reveal.length*100:100)+'%';};
 const finish=()=>{if(done)return;done=true;clearInterval(t);reveal.forEach(el=>{el.classList.remove('st-time-oculto');el.classList.add('st-time-visivel')});i=reveal.length;progress();$('#st-bola').style.display='none';$('#st-sub').textContent='CHAVEAMENTO COMPLETO! Todos os clubes foram posicionados.';$('#st-b').textContent='Fechar chaveamento';$('#st-b').onclick=()=>o.remove()};
 $('#st-b').onclick=finish;$('#st-sub').textContent=`${firstPhase.length} confrontos oficiais · sorteando e posicionando os clubes`;
 if(!reveal.length){finish();return}t=setInterval(()=>{if(done)return;const el=reveal[i++];if(el){el.classList.remove('st-time-oculto');el.classList.add('st-time-visivel')}progress();if(i>=reveal.length)finish()},220);
}

/* ---------- jogo do meu time (grande) ---------- */
function minha(){
 return P.filter(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id))
  .sort((a,b)=>a.rodada-b.rodada||String(a.data_hora).localeCompare(String(b.data_hora)))[0]}

function proximo(){
 let n=minha();
 if(CP&&(!n||String(CP.data_hora)<String(n.data_hora)))n={...CP,copa:true};
 if(AM&&(!n||String(AM.data_hora)<String(n.data_hora)))n={...AM,amistoso:true};
 return n}

function hero(){
 const n=proximo(),box=$('#hero');
 if(!n){box.innerHTML='<h3>Temporada concluída</h3><p class="mut">Não há mais partidas do seu time para jogar nesta temporada.</p>';return}
 const emAndamento=n.status==='EM_ANDAMENTO';
 box.innerHTML=`
  <div class="jh-top"><span class="jh-tag">${n.amistoso?'Amistoso':n.copa?'Copa do Brasil · '+esc(n.fase_nome):'Brasileirão · Rodada '+n.rodada}</span><span class="mut">${emAndamento?'Partida em andamento':esc(n.data_hora||'')}</span></div>
  <div class="jh-placar">
   <div class="jh-time">${crest(n.sigla_casa,110)}<b class="${n.clube_casa_id===C.clube_id?'eu':''}">${esc(n.clube_casa)}</b><small class="mut">Mandante</small></div>
   <div class="jh-x">X</div>
   <div class="jh-time">${crest(n.sigla_fora,110)}<b class="${n.clube_fora_id===C.clube_id?'eu':''}">${esc(n.clube_fora)}</b><small class="mut">Visitante</small></div>
  </div>
  ${n.local_partida?`<p class="jh-local mut">${esc(n.local_partida)}</p>`:''}
  <div class="jh-acao">
   <div class="jh-btns">
    <a class="btn jh-btn" href="ao_vivo.php?partida=${n.id}">${emAndamento?'▶ CONTINUAR PARTIDA':'▶ INICIAR PARTIDA'}</a>
    <button class="btn d jh-btn" id="pular-jogo" onclick="pularJogo(${n.id})">⏭ PULAR PARTIDA</button>
   </div>
   <a class="mut" href="carreira.php">Ajustar escalação</a>
  </div>
  <p class="mut jh-dica">A partida usa a última escalação salva na Carreira. Os outros jogos da rodada acontecem ao vivo junto com o seu.</p>`}

/* ---------- pular partida: simula e salva o resultado sem abrir o ao vivo ---------- */
async function pularJogo(id){
 const b=$('#pular-jogo');b.disabled=true;b.textContent='Simulando...';
 try{
  await api('ao_vivo/iniciar.php',{method:'POST',body:{partida_id:id}});
  const d=await api('ao_vivo/finalizar.php',{method:'POST',body:{partida_id:id}});
  location.replace('resultados.php?rodada='+d.rodada+'&temporada='+d.temporada_id+'&tipo='+(d.copa?'copa':d.amistoso?'amistoso':'liga'));
 }catch(e){alert(e.message);b.disabled=false;b.textContent='⏭ PULAR PARTIDA'}}

/* ---------- lista do Brasileirão ---------- */
function draw(){$('#rn').textContent='Rodada '+R;$('#l').innerHTML=P.filter(p=>p.rodada===R).map(p=>{const eu=p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id;return `<div class="match${eu?' meu':''}"><div><span class="cell">${crest(p.sigla_casa,22)}<b>${esc(p.clube_casa)}</b></span><span class="cell" style="margin-top:4px">${crest(p.sigla_fora,22)}<b>${esc(p.clube_fora)}</b></span></div><div class="sc">${p.gols_casa??'-'}<br>${p.gols_fora??'-'}</div><span class="mut">${p.status==='FINALIZADA'?'Encerrado':esc(p.data_hora)}</span><span></span></div>`}).join('')||'<p class="mut">Sem jogos.</p>'}

(async()=>{await header();C=await carreira();if(!C||!C.temporada_id)return;
 TID=C.temporada_id;
 P=(await api('agenda/listar.php',{query:{temporada_id:C.temporada_id}})).partidas;MAX=Math.max(1,...P.map(p=>p.rodada));
 const a=P.find(p=>p.status!=='FINALIZADA');R=a?a.rodada:MAX;draw();await copa();
 try{AM=(await api('agenda/calendario.php',{query:{temporada_id:TID}})).jogos.filter(j=>j.tipo==='AMISTOSO'&&j.status!=='FINALIZADA').sort((a,b)=>a.data_hora.localeCompare(b.data_hora))[0]||null}catch(e){}
 hero()})();
$('#pv').onclick=()=>{R=Math.max(1,R-1);draw()};$('#nx').onclick=()=>{R=Math.min(MAX,R+1);draw()};
</script>
<?php rodape();