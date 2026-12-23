<?php require __DIR__.'/inc/layout.php'; topo('Ao vivo','carreira.php'); ?>
<style>
.sb{position:fixed;inset:0;z-index:300;background:#000c;display:grid;place-items:center;padding:12px}.sb.hide{display:none}
.sb-box{width:min(1020px,100%);max-height:94vh;overflow:auto;background:var(--bg,#0b0f1a);border:1px solid var(--bd);border-radius:16px;padding:16px}
.sb-g{display:grid;grid-template-columns:1.15fr 1fr;gap:14px;align-items:start}
.sb-g .campo{min-height:0}
.jg.sel .shirt{filter:drop-shadow(0 0 8px #facc15) drop-shadow(0 0 3px #facc15)}.jg.sel .nm{background:#facc15;color:#000}
.bn.sel{border-color:#facc15;box-shadow:0 0 14px #facc15}
.sb-log{margin-top:12px;font-size:12px;display:grid;gap:4px}
@media(max-width:800px){.sb-g{grid-template-columns:1fr}}
</style>

<div style="background:#facc15;color:#000;padding:8px;font-weight:800;text-align:center;margin-bottom:12px"></div>
<div id="av-msg" class="card"><span class="mut">Carregando partida...</span></div>

<div id="live" class="hide">
 <div class="av-grid">

  <!-- COLUNA ESQUERDA: meu jogo -->
  <div class="av-col">
   <section class="av-box">
    <div class="av-title"><span id="av-comp">Brasileirão</span><span class="av-fase" id="av-fase">1º TEMPO</span></div>
    <div class="av-placar">
     <div class="av-time" id="av-casa"></div>
     <div class="av-centro">
      <div class="av-gols" id="av-gols">0 <i>x</i> 0</div>
      <div class="av-rel" id="av-rel">0'</div>
     </div>
     <div class="av-time r" id="av-fora"></div>
    </div>
    <div class="av-local" id="av-local"></div>
    <div class="av-prog"><i id="av-pg"></i><b id="av-m45"></b></div>
    <div class="av-ctrl">
     <button class="btn y" id="av-play">⏸ Pausar</button>
     <button class="btn d hide" id="av-pular-jogo">⏩ Pular partida</button>
     <a class="btn d hide" id="av-ajustar" href="carreira.php">⚙ Ajustar escalação</a>
     <div class="av-vel" id="av-vel"><span class="mut">Velocidade</span>
      <button class="btn d s" data-v="1">1x</button><button class="btn d s" data-v="2">2x</button><button class="btn d s" data-v="4">4x</button><button class="btn d s" data-v="8">8x</button><button class="btn d s" data-v="16">MAX</button>
     </div>
     <button class="btn d" id="av-pular">⏭ Fim do tempo</button>
     <span class="mut" style="font-size:12px;align-self:center">⎵ Espaço: substituições</span>
    </div>
    <div class="av-gol" id="av-gol"></div>
   </section>

   <section class="av-box">
    <div class="av-title"><span>Narração</span><span class="av-fase" id="av-nq"></span></div>
    <div class="av-narra" id="av-narra"></div>
   </section>
  </div>

  <!-- COLUNA DIREITA: rodada + tabela -->
  <aside class="av-col">
   <section class="av-box">
    <div class="av-title"><span>Outros jogos</span><span id="av-oq" class="av-fase"></span></div>
    <div class="av-tick" id="av-tick"><span class="mut">Os gols dos outros jogos aparecem aqui.</span></div>
    <div id="av-outros"></div>
   </section>

   <section class="av-box" id="av-tbbox">
    <div class="av-title"><span>Tabela ao vivo</span><span class="av-fase">Classificação</span></div>
    <div class="av-th"><b>#</b><i></i><span>Time</span><b>P</b><span>J</span><span>SG</span></div>
    <div class="av-tb" id="av-tb"></div>
    <div class="av-leg"><span><i class="lib"></i>G4</span><span><i class="reb"></i>Z3</span><span><i class="liv"></i>jogando agora</span><span class="mut">▲▼ posição vs. antes da rodada</span></div>
   </section>
  </aside>
 </div>

 <div class="card av-fim hide" id="av-fim"></div>
</div>

<div id="sb" class="sb hide"><div class="sb-box"><div class="row sp" style="margin-bottom:10px;flex-wrap:wrap;gap:8px"><h3>🔄 Substituições <small class="mut" id="sb-cnt"></small></h3><button class="btn y s" id="sb-x">▶ Continuar jogo (Espaço)</button></div><div id="sb-body"></div></div></div>

<script>
/* 1 minuto de jogo = MS[velocidade] milissegundos reais */
const MS={1:700,2:350,4:175,8:90,16:25};
const IC={TAT:'📋',SUB:'🔄',GOL:'⚽',AMARELO:'🟨',VERMELHO:'🟥',LANCE:'•',SIS:'🔔'};
const RH=32; /* altura de cada linha da tabela (px) - igual no CSS */
let D,MINHA,A1,A2,N,H1,KEY,msgTimer,tkTimer;
const ROW={},POSB={},PREV={};
const ST={tick:0,playing:false,intervalo:false,fim:false,salvando:false,erro:null,speed:2};

const lsv=(k,v)=>{try{if(v===undefined)return JSON.parse(localStorage.getItem(k));if(v===null)localStorage.removeItem(k);else localStorage.setItem(k,JSON.stringify(v))}catch(e){return null}};

/* tick -> texto do relógio (com acréscimos: 45+2', 90+3') */
function lab(t){t=Math.ceil(t);if(t<=45)return t+"'";if(t<=H1)return '45+'+(t-45)+"'";if(t<=90+A1)return (t-A1)+"'";return '90+'+(t-90-A1)+"'"}

function placarEm(m,t){
 if(!m.live)return m.gols_casa==null?null:[m.gols_casa,m.gols_fora];
 let c=0,f=0;for(const e of m.ev){if(e.tick>t)break;if(e.tipo==='GOL'){e.clube_id===m.clube_casa_id?c++:f++}}return[c,f]}

function prep(){
 D.partidas.forEach(m=>{
  m.live=m.status!=='FINALIZADA'&&m.tem_eventos;
  m.ev=m.eventos;let c=0,f=0;
  m.ev.forEach(e=>{if(e.tipo==='GOL'){e.clube_id===m.clube_casa_id?c++:f++;e.apos=[c,f]}});
 });
 MINHA=D.partidas.find(p=>p.id===D.minha_partida_id)}

function msg(t){$('#av-msg').innerHTML='<p>'+esc(t)+'</p><br><a class="btn y" href="carreira.php">Voltar à Carreira</a>';$('#av-msg').classList.remove('hide')}

/* ---------- tabela ao vivo ---------- */
/* mesmos critérios do ranking.php: pontos, vitórias, saldo, gols pró, nome */
function cmp(a,b){return b.pts-a.pts||b.v-a.v||(b.gp-b.gc)-(a.gp-a.gc)||b.gp-a.gp||a.clube.localeCompare(b.clube)}

function iniTabela(){
 const base=D.tabela_base||[];
 if(!base.length){$('#av-tbbox').classList.add('hide');return}
 [...base].sort(cmp).forEach((c,i)=>POSB[c.clube_id]=i+1);
 const box=$('#av-tb');box.innerHTML='';box.style.height=(base.length*RH)+'px';
 base.forEach(c=>{
  const r=document.createElement('div');r.className='av-tr';
  r.innerHTML=`<b class="p"></b><i class="mv"></i><span class="tm">${crest(c.sigla,18)}<span class="nm">${esc(c.clube)}</span><em class="lv"></em></span><b class="pt"></b><span class="j"></span><span class="sg"></span>`;
  r.style.top=((POSB[c.clube_id]-1)*RH)+'px';
  box.appendChild(r);ROW[c.clube_id]=r})}

/* tabela no minuto t = base + todos os jogos da rodada com o placar daquele minuto */
function tabela(t){
 const T={};(D.tabela_base||[]).forEach(c=>T[c.clube_id]={...c,live:false});
 const aplica=(id,gp,gc,vivo)=>{const o=T[id];if(!o)return;o.j++;o.gp+=gp;o.gc+=gc;
  if(gp>gc){o.v++;o.pts+=3}else if(gp===gc){o.e++;o.pts++}else o.d++;if(vivo)o.live=true};
 D.partidas.forEach(m=>{
  if(!m.tem_eventos)return;            /* jogo sem eventos já está na base */
  const s=placarEm(m,t);if(!s)return;
  const vivo=m.live&&t<N;
  aplica(m.clube_casa_id,s[0],s[1],vivo);aplica(m.clube_fora_id,s[1],s[0],vivo)});
 return Object.values(T).sort(cmp)}

function desenhaTabela(){
 if(!(D.tabela_base||[]).length)return;
 const L=tabela(ST.tick),n=L.length;
 L.forEach((c,i)=>{
  const r=ROW[c.clube_id];if(!r)return;const pos=i+1;
  r.style.top=(i*RH)+'px';
  r.querySelector('.p').textContent=pos;
  const d=POSB[c.clube_id]-pos,mv=r.querySelector('.mv');
  mv.textContent=d>0?'▲'+d:d<0?'▼'+(-d):'–';mv.className='mv '+(d>0?'up':d<0?'dn':'');
  r.querySelector('.pt').textContent=c.pts;r.querySelector('.j').textContent=c.j;
  const sg=c.gp-c.gc;r.querySelector('.sg').textContent=(sg>0?'+':'')+sg;
  r.classList.toggle('eu',c.clube_id===D.meu_clube_id);
  r.classList.toggle('vivo',c.live);
  r.classList.toggle('z-lib',n>=8&&pos<=4);
  r.classList.toggle('z-reb',n>=8&&pos>n-4);
  if(PREV[c.clube_id]!==undefined&&PREV[c.clube_id]!==pos){r.classList.remove('mudou');void r.offsetWidth;r.classList.add('mudou')}
  PREV[c.clube_id]=pos});
 return L}

/* ---------- desenho ---------- */
function faseTxt(){if(ST.fim)return'FIM DE JOGO';if(ST.intervalo)return'INTERVALO';if(ST.tick===0&&!ST.playing)return'PRÉ-JOGO';return ST.tick<=H1?'1º TEMPO':'2º TEMPO'}

/* gols (agrupados por jogador) e cartões de um clube, até o minuto atual */
function evsTime(clubeId){
 const g={},c=[];
 MINHA.ev.forEach(e=>{
  if(e.tick>ST.tick||e.clube_id!==clubeId)return;
  if(e.tipo==='GOL')(g[e.jogador]=g[e.jogador]||[]).push(lab(e.tick));
  else if(e.tipo==='AMARELO'||e.tipo==='VERMELHO')c.push(IC[e.tipo]+' '+e.jogador+' '+lab(e.tick))});
 return Object.entries(g).map(([n,m])=>'⚽ '+n+' '+m.join(', ')).concat(c).map(x=>`<div>${esc(x)}</div>`).join('')}

function narra(){
 const L=[{t:0,o:0,k:'SIS',x:`Apito inicial! ${MINHA.clube_casa} x ${MINHA.clube_fora}.`}];
 MINHA.ev.forEach(e=>{if(e.tick<=ST.tick)L.push({t:e.tick,o:1,k:e.tipo,x:e.texto,mine:e.clube_id===D.meu_clube_id})});
 if(ST.tick>=H1)L.push({t:H1,o:2,k:'SIS',x:'Fim do primeiro tempo.'});
 if(ST.tick>H1)L.push({t:H1+.5,o:0,k:'SIS',x:'Começa o segundo tempo!'});
 if(ST.tick>=N)L.push({t:N,o:2,k:'SIS',x:'Fim de jogo!'});
 L.sort((a,b)=>b.t-a.t||b.o-a.o);
 $('#av-nq').textContent=L.length+' lances';
 return L.map(l=>`<div class="av-ln k-${l.k}${l.k==='GOL'?(l.mine?' mine':' opp'):''}"><b>${l.k==='SIS'&&l.t===0?'':lab(l.t)}</b><span class="ic">${IC[l.k]||'•'}</span><p>${esc(l.x)}</p></div>`).join('')}

function render(){
 const m=MINHA,p=placarEm(m,ST.tick)||[0,0];
 const meuCasa=m.clube_casa_id===D.meu_clube_id,meuFora=m.clube_fora_id===D.meu_clube_id;
 $('#av-casa').innerHTML=`${crest(m.sigla_casa,64)}<b class="${meuCasa?'eu':''}">${esc(m.clube_casa)}</b><div class="av-evs">${evsTime(m.clube_casa_id)}</div>`;
 $('#av-fora').innerHTML=`${crest(m.sigla_fora,64)}<b class="${meuFora?'eu':''}">${esc(m.clube_fora)}</b><div class="av-evs">${evsTime(m.clube_fora_id)}</div>`;
 $('#av-gols').innerHTML=`${p[0]} <i>x</i> ${p[1]}`;
 $('#av-rel').textContent=ST.fim?'FIM':(ST.intervalo?'INT':lab(ST.tick));
 $('#av-fase').textContent=faseTxt();
 if(ST.fim)$('#av-gol').classList.remove('show');
 $('#av-local').textContent=m.local||'';
 $('#av-pg').style.width=(ST.tick/N*100)+'%';
 $('#av-m45').style.left=(H1/N*100)+'%';
 $('#av-narra').innerHTML=narra();

 /* outros jogos */
 const outros=D.partidas.filter(x=>x.id!==m.id);
 $('#av-oq').textContent=outros.length+' jogo'+(outros.length===1?'':'s');
 $('#av-outros').innerHTML=outros.map(o=>{
  const s=placarEm(o,ST.tick),txt=s?`${s[0]} x ${s[1]}`:'- x -',chave=s?s.join('-'):'';
  const flash=o.prev!==undefined&&o.prev!==chave&&s?' flash':'';o.prev=chave;
  const st=!o.live?(o.status==='FINALIZADA'?'ENC.':'—'):(ST.tick>=N?'ENC.':(ST.intervalo?'INT':lab(ST.tick)));
  return `<div class="av-jg${flash}"><span class="cell">${crest(o.sigla_casa,22)}<b>${esc(o.clube_casa)}</b></span><span class="av-sc">${txt}</span><span class="cell r"><b>${esc(o.clube_fora)}</b>${crest(o.sigla_fora,22)}</span><small class="mut">${st}</small></div>`}).join('')||'<p class="mut" style="padding:10px">Sem outros jogos nesta rodada.</p>';

 desenhaTabela();

 /* controles */
 const play=$('#av-play');
 play.classList.toggle('hide',ST.fim);
 play.textContent=ST.playing?'⏸ Pausar':(ST.intervalo?'▶ Começar 2º tempo':(ST.tick===0?'▶ Iniciar':'▶ Continuar'));
 $('#av-pular').disabled=ST.fim||ST.intervalo;
 const pre=ST.tick===0&&!ST.playing&&!ST.fim;
 $('#av-pular-jogo').classList.toggle('hide',!pre);
 $('#av-ajustar').classList.toggle('hide',!pre);
 $$('#av-vel [data-v]').forEach(b=>b.classList.toggle('on',+b.dataset.v===ST.speed));
 renderFim()}

function renderFim(){
 const box=$('#av-fim');
 if(!ST.fim){box.classList.add('hide');return}
 box.classList.remove('hide');
 if(ST.erro){box.innerHTML=`<p class="msg">${esc(ST.erro)}</p><button class="btn y" id="av-retry">Tentar salvar de novo</button>`;$('#av-retry').onclick=encerrar;return}
 if(ST.salvando){box.innerHTML='<span class="mut">Salvando resultado da rodada...</span>';return}
 const m=MINHA,p=placarEm(m,N)||[0,0];
 const meu=m.clube_casa_id===D.meu_clube_id?p[0]:p[1],eles=m.clube_casa_id===D.meu_clube_id?p[1]:p[0];
 const r=meu>eles?['Vitória!','hl']:meu<eles?['Derrota','msg']:['Empate','mut'];
 const pos=tabela(N).findIndex(c=>c.clube_id===D.meu_clube_id)+1;
 box.innerHTML=`<div class="row sp" style="flex-wrap:wrap;gap:14px"><div><h3 class="${r[1]}" style="font-size:22px">${r[0]}</h3><span class="mut">${esc(m.clube_casa)} ${p[0]} x ${p[1]} ${esc(m.clube_fora)} · Rodada ${D.rodada}${pos?' · Você está em '+pos+'º na tabela':''}</span></div>
  <div class="row" style="flex-wrap:wrap"><a class="btn y" href="carreira.php">Voltar à Carreira</a><a class="btn d" href="classificacao.php">Ver classificação</a><a class="btn d" href="partidas.php">Ver partidas</a></div></div>`}

/* ---------- avisos de gol ---------- */
function golFlash(e){
 const g=$('#av-gol');g.className='av-gol show '+(e.clube_id===D.meu_clube_id?'mine':'opp');
 g.textContent='GOOOL! '+(e.jogador||'');clearTimeout(msgTimer);msgTimer=setTimeout(()=>g.classList.remove('show'),2600)}

function tickerGol(m,e){
 const t=$('#av-tick');
 t.innerHTML=`<b>⚽ GOL</b> ${esc(m.sigla_casa)} <b>${e.apos[0]} x ${e.apos[1]}</b> ${esc(m.sigla_fora)} · ${esc(e.jogador||'')} <small>${lab(e.tick)}</small>`;
 t.classList.add('show');clearTimeout(tkTimer);tkTimer=setTimeout(()=>t.classList.remove('show'),4500)}

/* ---------- relógio ---------- */
function avancar(quieto){
 ST.tick++;lsv(KEY,ST.tick);
 if(!quieto)D.partidas.forEach(m=>m.ev.forEach(e=>{
  if(e.tick!==ST.tick||e.tipo!=='GOL')return;
  if(m.id===MINHA.id)golFlash(e);else if(m.live)tickerGol(m,e)}));
 if(ST.tick===H1){ST.playing=false;ST.intervalo=true}
 else if(ST.tick>=N){ST.playing=false;encerrar()}}

function pular(){
 if(ST.fim||ST.intervalo)return;
 const alvo=ST.tick<H1?H1:N;
 while(ST.tick<alvo)avancar(true);
 render()}

/* pré-jogo: simula a partida inteira de uma vez (sem animação) e já salva o resultado */
function pularPartida(){
 if(ST.fim||ST.tick>0||ST.playing)return;
 while(ST.tick<N&&!ST.fim){ST.intervalo=false;avancar(true)}
 render()}

async function encerrar(){
 ST.fim=true;ST.playing=false;ST.salvando=true;ST.erro=null;render();
 try{
  D=await api('ao_vivo/finalizar.php',{method:'POST',body:{partida_id:D.minha_partida_id,subs:SUBS()}});
  prep();lsv(KEY,null);lsv(KEY+'_s',null);lsv(KEY+'_t',null);location.replace('resultados.php?rodada='+D.rodada+'&temporada='+D.temporada_id+'&tipo='+(D.copa?'copa':D.amistoso?'amistoso':'liga'));return;
 }catch(e){ST.erro=e.message||'Não foi possível salvar o resultado.'}
 ST.salvando=false;render()}

let last=performance.now(),acc=0;
setInterval(()=>{
 const now=performance.now(),dt=now-last;last=now;
 if(!D||!ST.playing){acc=0;return}
 acc+=dt;
 let n=Math.min(200,Math.floor(acc/MS[ST.speed]));
 if(n<1)return;
 acc-=n*MS[ST.speed];
 while(n>0){
  if(!ST.playing)break;
  avancar();
  n--;
 }
 render();
},40);

$('#av-play').onclick=()=>{
 if(ST.fim)return;
 if(ST.intervalo){ST.intervalo=false;ST.playing=true}else ST.playing=!ST.playing;
 render()};
$('#av-vel').onclick=e=>{const b=e.target.closest('[data-v]');if(!b)return;ST.speed=+b.dataset.v;lsv('ng_live_vel',ST.speed);render()};
$('#av-pular').onclick=pular;
$('#av-pular-jogo').onclick=pularPartida;
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&SB.open)return sbFechar();
 if(e.code!=='Space'||e.target.closest('input,select,textarea'))return;e.preventDefault();if(e.repeat)return;if(e.target.closest('button'))e.target.blur();
 SB.open?sbFechar():sbAbrir()});

/* ---------- substituições (tecla Espaço) ---------- */
const SUBMAX=5,tpo=s=>s.replace(/\d+/g,''),ult=n=>n.trim().split(/\s+/).pop();
let SB={FORMS:[],STIL:{},estilo:'EQUILIBRADO',logs:[],ok:false,F:null,LINE:{},BANK:[],EL:[],NUM:{},c:['#334155','#fff'],sel:null,was:false,open:false,msg:''};
const SUBS=()=>lsv(KEY+'_s')||[];
function sbCoords(sl){const o={},row=(a,y)=>a.forEach((s,i)=>o[s]=[(i+1)/(a.length+1)*100,y]),of=t=>sl.filter(s=>tpo(s)===t);
 row(of('GOL'),88);const lat=of('LAT'),zag=of('ZAG');row(lat.length?[lat[0],...zag,lat[1]].filter(Boolean):zag,70);
 const m=of('MEI');if(m.length>4){row(m.slice(0,2),54);row(m.slice(2),36)}else row(m,46);row(of('ATA'),14);return o}
/* uniforme e camisa: iguais aos da tela Carreira */
const DEF={NOV:['#f5c400','#111111','liso'],JUV:['#00784a','#ffffff','listras'],VIL:['#d71920','#ffffff','liso'],FOR:['#1c4a9c','#d71920','aros'],CRI:['#f5c400','#111111','listras'],ACG:['#d71920','#111111','listras'],CRB:['#d71920','#ffffff','listras'],GOI:['#006b3f','#ffffff','liso'],SPT:['#c8102e','#111111','aros'],OPE:['#111111','#ffffff','listras'],SBE:['#f5c400','#111111','liso'],BSP:['#d71920','#ffffff','listras'],ATH:['#111111','#ffffff','listras'],CUI:['#f5c400','#00784a','liso'],NAU:['#c8102e','#ffffff','listras'],CEA:['#111111','#ffffff','listras'],AVA:['#1e4fa3','#ffffff','listras'],LON:['#5bb8e8','#ffffff','listras'],AMG:['#00843d','#111111','listras'],PON:['#ffffff','#111111','faixa'],FLA:['#c8102e','#111111','aros'],COR:['#ffffff','#111111','liso'],PAL:['#006437','#ffffff','liso'],SAO:['#ffffff','#e30613','faixa'],SAN:['#ffffff','#111111','liso'],VAS:['#111111','#ffffff','faixa'],FLU:['#7a1631','#00873e','listras'],BOT:['#111111','#ffffff','listras'],GRE:['#0d80bf','#111111','listras'],INT:['#e30613','#ffffff','liso'],CRU:['#1e4fa3','#ffffff','liso'],CAM:['#111111','#ffffff','listras']};
Object.assign(DEF,{CAP:['#c8102e','#111111','listras'],BAH:['#ffffff','#1e4fa3','liso'],RBB:['#ffffff','#e30613','liso'],VIT:['#e30613','#111111','aros'],MIR:['#f2c200','#006437','liso'],CFC:['#ffffff','#00533e','faixa'],REM:['#0b2a5b','#ffffff','liso'],CHA:['#00873e','#ffffff','liso']});
const defKit=s=>{const d=DEF[s]||['#334155','#ffffff','liso'];return{p:d[0],s:d[1],n:ink(d[0]),pad:d[2]}};
let SUID=0;
function shirt(k,num,w=48){const id='sh'+(++SUID),P='M18 4 L8 10 L2 24 L11 28 L14 22 L14 52 L46 52 L46 22 L49 28 L58 24 L52 10 L42 4 Q30 13 18 4Z';let pat='';
 if(k.pad==='listras')pat=[14,26,38].map(x=>`<rect x="${x}" y="0" width="6" height="56" fill="${k.s}"/>`).join('');
 else if(k.pad==='aros')pat=[9,21,33,45].map(y=>`<rect x="0" y="${y}" width="60" height="6" fill="${k.s}"/>`).join('');
 else if(k.pad==='faixa')pat=`<rect x="0" y="24" width="60" height="8" fill="${k.s}"/>`;
 else if(k.pad==='metades')pat=`<rect x="30" y="0" width="30" height="56" fill="${k.s}"/>`;
 const ty=(k.pad==='faixa')?45:(k.pad==='aros'?41:38);
 return `<svg class="shirt" width="${w}" height="${Math.round(w*56/60)}" viewBox="0 0 60 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="60" height="56" fill="${k.p}"/>${pat}<path d="M18 4 Q30 13 42 4 L40 1 Q30 8 20 1Z" fill="${k.s}"/></g><path d="${P}" fill="none" stroke="#000" stroke-opacity=".55" stroke-width="1.6"/>${num!=null?`<text x="30" y="${ty}" text-anchor="middle" font-size="19" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${k.n}" stroke="${ink(k.n)}" stroke-width="2" paint-order="stroke" stroke-linejoin="round">${num}</text>`:''}</svg>`}
async function sbLoad(){if(SB.ok)return;
 const c=(await api('carreira/atual.php')).carreira;
 const [e,f]=await Promise.all([api('elenco/listar.php',{query:{equipe_id:c.equipe_id}}),api('escalacao/obter.php',{query:{equipe_id:c.equipe_id}})]);
 SB.EL=e.jogadores;SB.NUM=lsv('ng_num_'+c.equipe_id)||{};SB.KIT=lsv('ng_kit_'+c.equipe_id)||defKit(c.sigla||'');
 const s=f.escalacao;SB.F=(s&&f.formacoes.find(x=>x.id===s.formacao_id))||f.formacoes[0];
 const ids=new Set(SB.EL.map(j=>j.jogador_id));SB.LINE={};
 if(s)s.jogadores.forEach(j=>{if(ids.has(j.jogador_id))SB.LINE[j.posicao_campo]=j.jogador_id});
 const used=new Set(Object.values(SB.LINE));
 SB.F.slots.forEach(sl=>{if(SB.LINE[sl])return;const j=SB.EL.filter(j=>j.posicao===tpo(sl)&&!used.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];if(j){SB.LINE[sl]=j.jogador_id;used.add(j.jogador_id)}});
 let bk=((s&&s.banco)||[]).filter(id=>ids.has(id)&&!used.has(id));
 if(!bk.length){const r=SB.EL.filter(j=>!used.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca),g=r.find(j=>j.posicao==='GOL'),o=g?[g]:[];r.forEach(j=>{if(o.length<9&&!o.includes(j))o.push(j)});bk=o.map(j=>j.jogador_id)}
 SB.BANK=bk.slice(0,9);SB.ok=true;
 SB.FORMS=f.formacoes;SB.STIL=f.estilos||{};SB.estilo=(s&&s.estilo)||'EQUILIBRADO';SB.logs=[];
 /* tática só deste jogo (a escalação salva na Carreira nunca é alterada) */
 const st=lsv(KEY+'_t'),F2=st&&SB.FORMS.find(x=>x.id===st.fid);
 if(F2){SB.F=F2;SB.LINE={};Object.entries(st.line||{}).forEach(([k,v])=>{if(ids.has(v)&&F2.slots.includes(k))SB.LINE[k]=v});
  SB.BANK=(st.bank||[]).filter(i=>ids.has(i)&&!Object.values(SB.LINE).includes(i));SB.estilo=st.estilo||SB.estilo;SB.logs=st.logs||[];
  SB.logs.forEach(l=>MINHA.ev.push({clube_id:D.meu_clube_id,tick:l.tick,tipo:'TAT',texto:l.texto}));MINHA.ev.sort((a,b)=>a.tick-b.tick);
  SUBS().forEach(x=>sbEventos(x.sai,x.entra,x.tick))}
 else SUBS().forEach(x=>sbAplica(x.sai,x.entra,x.tick,true))}
function sbSalvar(){lsv(KEY+'_t',{fid:SB.F.id,estilo:SB.estilo,line:SB.LINE,bank:SB.BANK,logs:SB.logs})}
function sbLog(texto){SB.logs.push({tick:ST.tick,texto});MINHA.ev.push({clube_id:D.meu_clube_id,tick:ST.tick,tipo:'TAT',texto});MINHA.ev.sort((a,b)=>a.tick-b.tick);sbSalvar()}
/* narração da troca + gols futuros de quem saiu passam para quem entrou */
function sbEventos(saiId,entId,tick){
 const sai=SB.EL.find(j=>j.jogador_id===saiId),ent=SB.EL.find(j=>j.jogador_id===entId);if(!sai||!ent)return;
 MINHA.ev.push({clube_id:D.meu_clube_id,tick,tipo:'SUB',jogador:ent.jogador,texto:'Substituição! '+ent.jogador+' entra no lugar de '+sai.jogador+'.'});
 MINHA.ev.sort((a,b)=>a.tick-b.tick);
 MINHA.ev.forEach(e=>{if(e.tipo!=='GOL'||e.clube_id!==D.meu_clube_id||e.tick<=tick)return;
  if(e.jogador_id===saiId){e.texto=e.texto.split(e.jogador).join(ent.jogador);e.jogador_id=entId;e.jogador=ent.jogador}
  if(e.assistente_id===saiId){e.texto=e.texto.split(e.assistente).join(ent.jogador);e.assistente_id=entId;e.assistente=ent.jogador}})}
function sbAplica(saiId,entId,tick,replay){
 const sl=Object.keys(SB.LINE).find(k=>SB.LINE[k]===saiId);if(!sl)return;
 SB.LINE[sl]=entId;SB.BANK=SB.BANK.filter(x=>x!==entId);sbEventos(saiId,entId,tick);
 if(!replay){const l=SUBS();l.push({tick,sai:saiId,entra:entId});lsv(KEY+'_s',l)}sbSalvar()}
/* troca de formação: reaproveita os jogadores do XI por posição e completa com o banco */
function sbFormacao(id){const F2=SB.FORMS.find(x=>x.id===id);if(!F2||F2.id===SB.F.id)return;
 const by=i=>SB.EL.find(j=>j.jogador_id===i),bk=()=>SB.BANK.map(by).filter(Boolean),
  pool=Object.values(SB.LINE).map(by).filter(Boolean).sort((a,b)=>b.forca-a.forca),NL={},used=new Set();
 F2.slots.forEach(s=>{const j=pool.find(p=>!used.has(p.jogador_id)&&p.posicao===tpo(s));if(j){NL[s]=j.jogador_id;used.add(j.jogador_id)}});
 F2.slots.forEach(s=>{if(NL[s])return;
  let j=bk().filter(x=>!used.has(x.jogador_id)&&x.posicao===tpo(s)).sort((a,b)=>b.forca-a.forca)[0];
  if(!j)j=[...pool,...bk()].filter(x=>!used.has(x.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];
  if(j){NL[s]=j.jogador_id;used.add(j.jogador_id)}});
 const sobra=pool.filter(p=>!used.has(p.jogador_id)).map(p=>p.jogador_id);
 SB.BANK=SB.BANK.filter(i=>!used.has(i));sobra.forEach(i=>{if(SB.BANK.length<9)SB.BANK.push(i)});
 SB.LINE=NL;SB.F=F2;SB.sel=null;sbLog('Mudança tática: formação '+F2.nome+'.')}
function sbEstilo(k){if(!SB.STIL[k]||k===SB.estilo)return;SB.estilo=k;sbLog('Mudança tática: estilo '+SB.STIL[k].nome+'.')}
const pc=v=>{const n=Math.round((v-1)*100);return(n>0?'+':'')+n+'%'};
function sbDraw(){const b=$('#sb-body'),n=SUBS().length;$('#sb-cnt').textContent='· '+n+'/'+SUBMAX+' feitas';
 if(!SB.ok){b.innerHTML='<p class="mut">Carregando escalação...</p>';return}
 const co=sbCoords(SB.F.slots),by=id=>SB.EL.find(j=>j.jogador_id===id),K=SB.KIT;
 const xi=SB.F.slots.map(s=>by(SB.LINE[s])).filter(Boolean),ov=xi.length?Math.round(xi.reduce((a,j)=>a+j.forca,0)/xi.length):'—';
 const E=SB.STIL[SB.estilo]||{ataque:1,defesa:1},efe='Ataque '+pc((SB.F.mod_ataque||1)*E.ataque)+' · defesa '+pc((SB.F.mod_defesa||1)*E.defesa)+'.';
 const campo=SB.F.slots.map(s=>{const j=by(SB.LINE[s]);if(!j)return '';const [x,y]=co[s],sel=SB.sel&&SB.sel.t==='c'&&SB.sel.id===j.jogador_id;
  return `<div class="jg${sel?' sel':''}" data-c="${j.jogador_id}" style="left:${x}%;top:${y}%"><span class="ov">${j.forca}</span>${shirt(K,SB.NUM[j.jogador_id],50)}<b class="nm">${esc(ult(j.jogador))}</b></div>`}).join('');
 const banco=SB.BANK.map(by).filter(Boolean).map(j=>{const sel=SB.sel&&SB.sel.t==='b'&&SB.sel.id===j.jogador_id;
  return `<div class="bn${sel?' sel':''}" data-b="${j.jogador_id}">${shirt(K,SB.NUM[j.jogador_id],42)}<b>${esc(ult(j.jogador))}</b><small>${j.posicao} · ${j.forca}</small></div>`}).join('')||'<span class="mut">Sem reservas relacionados.</span>';
 const log=SUBS().map(x=>{const a=by(x.sai),e=by(x.entra);return a&&e?`<div>🔄 ${lab(x.tick)} · ⬆ ${esc(e.jogador)} · ⬇ ${esc(a.jogador)}</div>`:''}).join('');
 b.innerHTML=`<div class="sb-g"><div class="card"><div class="row sp" style="flex-wrap:wrap;gap:8px"><h3>Escalação</h3><div class="row" style="gap:8px;flex-wrap:wrap"><select id="sb-es" style="width:150px">${Object.entries(SB.STIL).map(([k,v])=>`<option value="${k}"${k===SB.estilo?' selected':''}>${esc(v.nome)}</option>`).join('')}</select><select id="sb-fm" style="width:120px">${SB.FORMS.map(x=>`<option value="${x.id}"${x.id===SB.F.id?' selected':''}>${esc(x.nome)}</option>`).join('')}</select></div></div><p class="mut" style="font-size:12px;margin:8px 0 0">Overall <b class="hl">${ov}</b> · ${efe} Vale só neste jogo: a escalação salva na Carreira não muda.</p><div class="campo"><i class="mk mid"></i><i class="mk circ"></i><i class="mk ga"></i><i class="mk gb"></i><i class="mk pa"></i><i class="mk pb"></i>${campo}</div></div>
  <div class="card"><div class="row sp"><h3>Banco de reservas <small class="mut">· vão pro jogo</small></h3><span class="mut">${SB.BANK.length}/9</span></div><div class="bench" style="margin-top:10px">${banco}</div><div class="sb-log">${log||'<span class="mut">Nenhuma substituição feita.</span>'}</div><p class="mut" style="font-size:12px;margin:12px 0 0">${esc(SB.msg||'Toque em um titular e depois em um reserva para substituir (máx. '+SUBMAX+').')}</p></div></div>`}
$('#sb-body').onchange=e=>{if(e.target.id==='sb-fm')sbFormacao(+e.target.value);else if(e.target.id==='sb-es')sbEstilo(e.target.value);else return;render();sbDraw()};
$('#sb-body').onclick=e=>{const c=e.target.closest('[data-c]'),b=e.target.closest('[data-b]');if(!c&&!b)return;
 const t=c?'c':'b',id=+(c||b).dataset[t];SB.msg='';
 if(SB.sel&&SB.sel.t!==t){const sai=t==='c'?id:SB.sel.id,ent=t==='b'?id:SB.sel.id;
  if(SUBS().length>=SUBMAX){SB.msg='Limite de '+SUBMAX+' substituições atingido.';SB.sel=null}
  else{sbAplica(sai,ent,ST.tick);SB.sel=null;SB.msg='Substituição feita!';render()}}
 else SB.sel=(SB.sel&&SB.sel.t===t&&SB.sel.id===id)?null:{t,id};
 sbDraw()};
async function sbAbrir(){if(ST.fim||SB.open)return;SB.open=true;SB.was=ST.playing;ST.playing=false;SB.sel=null;SB.msg='';
 $('#sb').classList.remove('hide');render();sbDraw();
 try{await sbLoad()}catch(e){$('#sb-body').innerHTML='<p class="msg">'+esc(e.message||'Não foi possível carregar a escalação.')+'</p>';return}
 sbDraw()}
function sbFechar(){if(!SB.open)return;SB.open=false;$('#sb').classList.add('hide');if(SB.was&&!ST.intervalo&&!ST.fim)ST.playing=true;SB.was=false;render()}
$('#sb-x').onclick=sbFechar;$('#sb').onclick=e=>{if(e.target.id==='sb')sbFechar()};

/* ---------- início ---------- */
(async()=>{
 await header();
 const id=+new URLSearchParams(location.search).get('partida');
 if(!id)return msg('Partida não informada.');
 try{D=await api('ao_vivo/iniciar.php',{method:'POST',body:{partida_id:id}})}
 catch(e){return msg(e.message)}
 [A1,A2]=D.acrescimos;N=D.total_ticks;H1=45+A1;KEY='ng_live_'+id;
 prep();iniTabela();
 if(SUBS().length)sbLoad().then(render).catch(()=>{});
 const v=lsv('ng_live_vel');if(MS[v])ST.speed=v;

 $('#av-comp').textContent=D.amistoso?'Amistoso':D.copa?'Copa do Brasil · '+D.fase_nome:'Brasileirão · Rodada '+D.rodada;
 if(D.copa||D.amistoso)$('#av-tbbox').classList.add('hide');
 $('#av-msg').classList.add('hide');$('#live').classList.remove('hide');

 if(MINHA.status==='FINALIZADA'){ST.tick=N;ST.fim=true}
 else{
  const salvo=Math.max(0,Math.min(N,parseInt(lsv(KEY))||0));
  ST.tick=salvo;
  if(salvo>=N){render();return encerrar()}
  if(salvo===0)ST.playing=true;           // partida nova: já começa rolando
  else if(salvo===H1)ST.intervalo=true;   // voltou no intervalo
  /* voltou no meio do jogo: fica pausado, é só apertar Continuar */
 }
 render()})();
</script>
<?php rodape();