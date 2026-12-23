/* Tela DIRETORIA: conversas, reuniões, orçamento, bônus e demissão. Depende de app.js (api, $, esc, brl, crest, cores). */
const Diretoria=(()=>{
const REDUZ=matchMedia('(prefers-reduced-motion: reduce)').matches;
const sleep=ms=>new Promise(r=>setTimeout(r,REDUZ?Math.min(ms,20):ms));
const ABAS=[['visao','Visão geral'],['conversar','Conversar'],['reunioes','Reuniões'],['objetivos','Objetivos e bônus'],['financas','Finanças'],['mensagens','Mensagens'],['contrato','Contrato']];
const ICO={liga:'🏆',copa:'🥇',seq:'🔥',gols:'⚽',reforcos:'🧾'};
const ESTADO={ABERTO:'Em andamento',CONCLUIDO:'Concluído',FALHOU:'Não cumprido',RESGATADO:'Resgatado ✓'};
let S=null,ABA='visao',OCUP=false,TOPICO=null,UID=0,PRIMEIRA=true,LIDAS=false;
const R=()=>$('#dr');

/* ---------- utilitários ---------- */
const corConf=v=>v>=65?'#a3e635':(v>=40?'#facc15':'#f87171');
const emoji=v=>v>=80?'😄':v>=60?'🙂':v>=40?'😐':v>=20?'😠':'🤬';
const classe=v=>v>=65?'ok':(v>=40?'meio':'mau');
const mem=k=>S.membros.find(m=>m.papel===k);
const EU=()=>({papel:'voce',tom:2,nome:'Você',cargo:'Treinador'});
const nomeDe=k=>k==='voce'?'Você':(mem(k)?mem(k).nome:'');
function toast(txt,tom=''){let t=$('#dr-toast');if(!t){t=document.createElement('div');t.id='dr-toast';t.className='dr-toast';document.body.appendChild(t)}
 const e=document.createElement('div');e.className='dr-t '+tom;e.textContent=txt;t.appendChild(e);setTimeout(()=>e.remove(),4200)}
async function digitar(el,txt,vel=14){if(REDUZ){el.textContent=txt;return}for(let i=1;i<=txt.length;i++){el.textContent=txt.slice(0,i);await new Promise(r=>setTimeout(r,vel))}}
function contar(el,de,para,dur=900,fmt=v=>Math.round(v)){if(!el)return;if(REDUZ||de===para){el.textContent=fmt(para);return}
 const t0=performance.now();(function f(t){const k=Math.min(1,(t-t0)/dur),e=1-Math.pow(1-k,3);el.textContent=fmt(de+(para-de)*e);if(k<1)requestAnimationFrame(f)})(t0)}
function moedas(origem){const r=origem.getBoundingClientRect();if(REDUZ)return;
 for(let i=0;i<16;i++){const m=document.createElement('i');m.className='dr-moeda';m.style.left=(r.left+r.width/2)+'px';m.style.top=(r.top+r.height/2)+'px';
  m.style.setProperty('--dx',(Math.random()*240-120)+'px');m.style.setProperty('--dy',(-80-Math.random()*140)+'px');m.style.animationDelay=(i*25)+'ms';
  document.body.appendChild(m);setTimeout(()=>m.remove(),1500)}}
function flutuar(delta){const g=$('#dr-gc');if(!g||!delta)return;const e=document.createElement('span');e.className='dr-delta';
 e.style.color=delta>0?'#a3e635':'#f87171';e.textContent=(delta>0?'+':'')+delta;g.appendChild(e);setTimeout(()=>e.remove(),1700)}

/* ---------- avatar SVG ---------- */
const PELE=['#f1c9a5','#e0ac82','#c68a5e','#8d5a3b','#6b4026','#f6d7bd'],CABELO=['#1b1b1b','#3b2a20','#6b4a2f','#9a9a9a','#0d0d0d','#5a3b1c'];
function avatar(m,w=72){const id=++UID,pele=PELE[m.tom%6],cab=CABELO[(m.tom+2)%6];
 let t=m.papel==='presidente'?['#1e293b','#c8102e']:m.papel==='futebol'?['#14532d','#facc15']:m.papel==='financeiro'?['#4c1d95','#fbbf24']:null;
 if(!t){const [a,b]=cores(S.clube.sigla);t=[a,b]}
 const fem=m.papel==='financeiro',treino=m.papel==='voce';
 return `<svg class="dr-av" width="${w}" height="${w}" viewBox="0 0 100 100"><defs><linearGradient id="avg${id}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a3a5a"/><stop offset="1" stop-color="#121a2c"/></linearGradient><clipPath id="avc${id}"><circle cx="50" cy="50" r="48"/></clipPath></defs>
 <circle cx="50" cy="50" r="48" fill="url(#avg${id})"/><g clip-path="url(#avc${id})">
 ${fem?`<path d="M25 44 Q22 78 34 84 L66 84 Q78 78 75 44Z" fill="${cab}"/>`:''}
 <path d="M6 100 Q8 70 50 66 Q92 70 94 100Z" fill="${t[0]}"/>
 ${treino?`<path d="M38 67 L50 78 L62 67 L58 66 L50 72 L42 66Z" fill="${t[1]}"/>`:`<path d="M40 67 L50 84 L60 67Z" fill="#f8fafc"/><path d="M48 72 L52 72 L54 90 L50 95 L46 90Z" fill="${t[1]}"/>`}
 <rect x="43" y="54" width="14" height="15" rx="5" fill="${pele}" style="filter:brightness(.88)"/>
 <ellipse cx="50" cy="41" rx="17" ry="20" fill="${pele}"/>
 <path d="M32 40 Q30 18 50 18 Q70 18 68 40 Q63 27 50 27 Q37 27 32 40Z" fill="${cab}"/>
 <circle cx="43" cy="42" r="1.9" fill="#111"/><circle cx="57" cy="42" r="1.9" fill="#111"/>
 <path d="M39 37 Q43 35 47 37M53 37 Q57 35 61 37" stroke="${cab}" stroke-width="1.6" fill="none" stroke-linecap="round"/>
 <ellipse class="mouth" cx="50" cy="52" rx="5" ry="1.5" fill="#7a2e2e"/></g></svg>`}

/* ---------- cena / diálogo ---------- */
function cena(quem,id){return `<div class="dr-cena" id="${id}"><div class="dr-janela"></div><div class="dr-mesa"></div>${quem.map(([k,m])=>
 `<div class="dr-pessoa ${k==='voce'?'':'dr-bob'}" data-q="${k}">${avatar(m,quem.length>2?72:88)}<span class="dr-nome">${esc(m.nome)}</span><small>${esc(m.cargo)}</small></div>`).join('')}</div>`}
async function tocar(falas,chat,palco){
 for(const f of falas){const lado=f.quem==='voce'?'dir':'esq',p=palco&&palco.querySelector(`[data-q="${f.quem}"]`);
  const b=document.createElement('div');b.className='dr-bolha '+lado;b.innerHTML=`<span class="dr-quem">${esc(nomeDe(f.quem))}</span><p><span class="dr-pontos"><i></i><i></i><i></i></span></p>`;
  chat.appendChild(b);chat.scrollTop=chat.scrollHeight;if(p)p.classList.add('falando');await sleep(600);
  const t=b.querySelector('p');t.textContent='';await digitar(t,f.texto,13);chat.scrollTop=chat.scrollHeight;if(p)p.classList.remove('falando');await sleep(320)}}

/* ---------- topo: medidores, estatísticas, alertas ---------- */
const CIRC=2*Math.PI*52;
function gauge(id,rot,v,extra=''){return `<div class="dr-gauge" ${extra}><svg viewBox="0 0 120 120"><circle class="bg" cx="60" cy="60" r="52"/><circle class="fg" id="${id}f" cx="60" cy="60" r="52" stroke-dasharray="${CIRC}" stroke-dashoffset="${CIRC}" style="color:${corConf(v)};stroke:${corConf(v)}"/></svg><div class="dr-gv"><b id="${id}n">0</b><small>${rot}</small></div></div>`}
function chipTxt(){const d=S.diretoria;if(d.status==='DEMITIDO')return['Demitido','mau'];if(d.status==='DEMISSAO_PEDIDA')return['Saiu do clube','meio'];
 if(d.ultimato)return['ULTIMATO','mau'];const c=d.confianca;return[c>=80?'Apoio total':c>=60?'Situação estável':c>=40?'Em observação':'Pressionado',classe(c)]}
function montarTopo(){const [a,b]=cores(S.clube.sigla);
 return `<section class="dr-hero dr-in" id="dr-hero" style="--c1:${a};--c2:${b}">
 <div class="dr-id">${crest(S.clube.sigla,62)}<div style="min-width:0"><span class="mut">Diretoria · Temporada ${S.temporada.numero} (${S.temporada.ano})</span><h2>${esc(S.clube.nome)}</h2><span class="dr-chip" id="dr-chip"></span></div></div>
 <div class="dr-gauges">${gauge('dr-gc','Confiança',0,'id="dr-gc"')}${gauge('dr-gt','Torcida',0)}</div>
 <div class="stats"><div class="stat"><small>Posição</small><b id="dr-pos">—</b></div><div class="stat"><small>Pontos</small><b id="dr-pts">—</b></div><div class="stat"><small>Forma</small><div class="dr-forma" id="dr-forma"></div></div><div class="stat"><small>Caixa</small><b class="hl" id="dr-caixa">—</b></div></div>
 </section><div id="dr-alertas"></div><div class="tabs dr-tabs" id="dr-tabs"></div><div id="dr-v"></div>`}
let ANT={conf:0,tor:0,caixa:0};
function pintarTopo(){const d=S.diretoria,de=S.desempenho;
 const [ct,cc]=chipTxt(),chip=$('#dr-chip');chip.textContent=ct;chip.className='dr-chip '+cc;
 for(const [id,v,k] of [['dr-gc',d.confianca,'conf'],['dr-gt',d.torcida,'tor']]){const f=$('#'+id+'f');f.style.strokeDashoffset=CIRC*(1-v/100);f.style.color=f.style.stroke=corConf(v);contar($('#'+id+'n'),ANT[k],v);ANT[k]=v}
 $('#dr-pos').textContent=de.jogos?de.posicao+'º':'—';$('#dr-pts').textContent=de.pontos;
 $('#dr-forma').innerHTML=de.forma.length?de.forma.map(x=>`<span class="dr-f ${x}">${x}</span>`).join(''):'<span class="mut">—</span>';
 contar($('#dr-caixa'),ANT.caixa,S.clube.saldo,900,brl);ANT.caixa=S.clube.saldo;const sd=$('#saldo');if(sd)sd.textContent=brl(S.clube.saldo);
 let al='';if(d.ultimato)al+=`<div class="dr-alerta ult"><span style="font-size:24px">⚠️</span><div><b>ULTIMATO DA DIRETORIA</b><br><span class="mut" style="color:#fecaca">Você tem ${d.ultimato.jogos_restantes} jogo(s) para reagir, ou será demitido.</span></div></div>`;
 if(S.promessa)al+=`<div class="dr-alerta pro"><span style="font-size:22px">🤝</span><div><b>Promessa em andamento:</b> vencer ${S.promessa.req} jogos seguidos. Restam ${S.promessa.restantes} jogo(s).</div></div>`;
 if(S.bonus_pendente>0)al+=`<div class="dr-alerta bonus" data-aba="objetivos"><span style="font-size:22px">💰</span><div><b>Bônus disponível: ${brl(S.bonus_pendente)}</b> · clique para resgatar</div></div>`;
 $('#dr-alertas').innerHTML=al;
 const pend=S.objetivos.filter(o=>o.estado==='CONCLUIDO').length;
 $('#dr-tabs').innerHTML=ABAS.map(([k,n])=>{const b=k==='objetivos'&&pend?`<span class="dr-badge">${pend}</span>`:(k==='mensagens'&&S.nao_lidas?`<span class="dr-badge">${S.nao_lidas}</span>`:'');return `<span class="tab${k===ABA?' on':''}" data-aba="${k}">${n}${b}</span>`}).join('')}

/* ---------- abas ---------- */
function vVisao(){const d=S.diretoria,de=S.desempenho,N=de.times,m=S.meta.posicao;
 const ps=x=>N>1?((x-1)/(N-1)*100):0;
 const cards=S.membros.map((x,i)=>`<div class="card dr-membro dr-in" style="--i:${i}"><div class="dr-bob" style="animation-delay:${i*.4}s">${avatar(x,92)}</div><div><h4>${esc(x.nome)}</h4><span class="cargo">${esc(x.cargo)}</span></div>
  <div class="dr-humor"><div class="linha"><span>Humor ${emoji(x.humor)}</span><b>${x.humor}%</b></div><div class="dr-barra"><i data-w="${x.humor}" style="background:${corConf(x.humor)}"></i></div></div>
  <div class="dr-citacao"><span data-fala="${esc(x.frase)}"></span></div></div>`).join('');
 const copa=S.copa?(S.copa.campeao?'🏆 Campeão da Copa do Brasil':S.copa.marco==='FORA'?'Fora da Copa':S.copa.eliminado?'Eliminado: '+esc(S.copa.fase_nome):'Copa do Brasil: '+esc(S.copa.fase_nome)):'Sem Copa';
 return `<div class="dr-membros">${cards}</div>
 <div class="grid g2" style="margin-top:14px">
  <div class="card dr-in" style="--i:3"><h3>Meta da temporada</h3><p class="mut" style="margin:4px 0 0">${esc(S.meta.nome)}</p>
   <div class="dr-trilha"><div class="dr-zona" data-zw="${ps(m)}"></div>
    ${Array.from({length:N},(_,i)=>`<span class="dr-tick" style="left:${ps(i+1)}%">${i+1}</span>`).join('')}
    <span class="dr-meta" style="left:${ps(m)}%">META ${m}º</span>
    <span class="dr-voce" data-vl="${ps(de.jogos?de.posicao:N)}" style="left:0">${crest(S.clube.sigla,26)}</span></div>
   <p style="margin:34px 0 0">${de.jogos?`Você está em <b class="${de.posicao<=m?'hl':''}" style="${de.posicao>m?'color:var(--mau)':''}">${de.posicao}º lugar</b> com ${de.pontos} pontos em ${de.jogos}/${de.total_jogos} jogos.`:'A temporada ainda não começou.'}</p></div>
  <div class="card dr-in dr-lista" style="--i:4"><h3>Situação</h3>
   <div class="dr-chipinfo"><span class="mut">Campanha</span><b>${de.vitorias}V ${de.empates}E ${de.derrotas}D · ${de.gols_pro}:${de.gols_contra} gols</b></div>
   <div class="dr-chipinfo"><span class="mut">Copa</span><b>${copa}</b></div>
   <div class="dr-chipinfo"><span class="mut">Estrutura do clube</span><b>Nível ${d.estrutura} · ${esc(d.estrutura_nome)}</b></div>
   <div class="row" style="margin-top:4px;flex-wrap:wrap"><button class="btn y s" data-aba="conversar">Conversar</button><button class="btn o s" data-aba="reunioes">Pedir orçamento</button>${S.bonus_pendente>0?`<button class="btn s" data-aba="objetivos">Resgatar bônus</button>`:''}</div></div>
 </div>`}
function posVisao(){requestAnimationFrame(()=>{$$('.dr-barra i[data-w]').forEach(i=>i.style.width=i.dataset.w+'%');$$('.dr-zona[data-zw]').forEach(z=>z.style.width=z.dataset.zw+'%');$$('.dr-voce[data-vl]').forEach(v=>v.style.left=v.dataset.vl+'%')});
 $$('[data-fala]').forEach(async(el,i)=>{const t=el.dataset.fala;if(!PRIMEIRA){el.textContent=t;return}await sleep(500+i*500);await digitar(el,t,16)});PRIMEIRA=false}

function vConversar(){const p=mem('presidente'),e=S.esperas.conversa;
 const topo=S.diretoria.status==='ATIVA';
 return `<div class="card dr-in"><div class="row sp" style="flex-wrap:wrap"><div><h3>Sala do presidente</h3><span class="mut">Escolha um assunto. A resposta depende da sua postura e da confiança atual.</span></div></div>
 <div style="margin-top:12px">${cena([['presidente',p],['voce',EU()]],'dr-palco')}</div>
 <div class="dr-chat" id="dr-chat"></div><div id="dr-res"></div></div>
 ${e>0?`<div class="dr-aviso">A diretoria só recebe você de novo depois de mais ${e} jogo(s).</div>`:''}
 <div class="dr-topicos">${S.conversas.map((t,i)=>`<button class="dr-topico dr-in${TOPICO===t.id?' on':''}" style="--i:${i}" data-top="${t.id}" ${(!topo||e>0)?'disabled':''}><span class="ico">${t.icone}</span><b>${esc(t.titulo)}</b><span>${esc(t.desc)}</span></button>`).join('')}</div>
 <div id="dr-ops">${opcoes()}</div>`}
function opcoes(){const t=S.conversas.find(x=>x.id===TOPICO);if(!t)return'';
 return `<div class="dr-opcoes">${t.opcoes.map(o=>`<button class="dr-opcao" data-conv="${t.id}|${o.id}"><span>${esc(o.rotulo)}</span><span class="dr-tom">${esc(o.tom)}</span></button>`).join('')}</div>`}
async function posConversar(){const c=$('#dr-chat');if(!c||c.children.length)return;
 const f={role:0};const b=document.createElement('div');b.className='dr-bolha esq';b.innerHTML=`<span class="dr-quem">${esc(mem('presidente').nome)}</span><p></p>`;c.appendChild(b);
 await digitar(b.querySelector('p'),mem('presidente').frase,12)}
async function conversar(tp,op){if(OCUP)return;OCUP=true;$$('.dr-opcao,.dr-topico').forEach(b=>b.disabled=true);
 const chat=$('#dr-chat'),palco=$('#dr-palco');let r;
 try{r=await api('diretoria/conversar.php',{method:'POST',body:{topico:tp,opcao:op}})}catch(e){toast(e.message,'ruim');OCUP=false;vista();return}
 chat.innerHTML='';await tocar(r.acao.falas,chat,palco);
 const a=r.acao,bom=a.resultado==='BOM';const d=document.createElement('div');d.className='dr-resultado '+(bom?'bom':'ruim');
 d.innerHTML=`<span style="font-size:22px">${bom?'👍':'👎'}</span><span>${bom?'A diretoria gostou da conversa.':'A conversa não foi bem.'} Confiança ${a.delta>0?'+':''}${a.delta}${a.premio?` · Verba extra: ${brl(a.premio)}`:''}</span>`;
 $('#dr-res').innerHTML='';$('#dr-res').appendChild(d);flutuar(a.delta);if(a.premio)toast('+'+brl(a.premio)+' no caixa','bom');
 TOPICO=null;S=r;pintarTopo();OCUP=false;
 const ops=$('#dr-ops');if(ops)ops.innerHTML='';$$('.dr-topico').forEach(b=>{b.disabled=true;b.classList.remove('on')})}

function vReunioes(){const E=S.esperas,r=S.reunioes,ativo=S.diretoria.status==='ATIVA',ex=r.estrutura;
 const aviso=n=>n>0?`<div class="dr-aviso">Disponível após mais ${n} jogo(s).</div>`:'';
 const ch=c=>({'Provável':'p','Arriscado':'a','Difícil':'d','Recusado':'r'}[c]||'a');
 return `<div class="dr-cards3">
 <div class="card dr-reu dr-in" style="--i:0"><h3>💶 Pedir orçamento</h3><p class="mut">Peça uma verba à diretoria financeira para contratações. Quanto maior o pedido, menor a chance.</p>
  ${r.orcamento.map((t,i)=>`<button class="dr-tier${i===0?' on':''}" data-tier="${t.nivel}"><b>${brl(t.valor)}</b><span class="dr-chance ${ch(t.chance)}">${t.chance}</span></button>`).join('')}
  ${aviso(E.orcamento)}<button class="btn y" id="dr-orc" ${!ativo||E.orcamento>0?'disabled':''}>Solicitar reunião</button></div>
 <div class="card dr-reu dr-in" style="--i:1"><h3>🎯 Negociar metas</h3><p class="mut">Meta mais ousada rende bônus maior; meta mais segura reduz a pressão, mas custa confiança.</p>
  ${S.meta.opcoes.map(o=>`<button class="dr-tier" data-meta="${o.pos}" ${o.atual||!ativo||E.metas>0?'disabled':''} style="${o.atual?'border-color:var(--g2)':''}"><span>${esc(o.nome)}</span><b class="hl">${o.atual?'Atual':brl(o.rec)}</b></button>`).join('')}
  ${aviso(E.metas)}</div>
 <div class="card dr-reu dr-in" style="--i:2"><h3>🏟️ Melhorar a estrutura</h3><p class="mut">Estádio e CT melhores aumentam a bilheteria e animam a torcida.</p>
  <div class="dr-niveis">${Array.from({length:ex.max},(_,i)=>`<i class="${i<ex.nivel?'on':''}"></i>`).join('')}</div>
  <p>Nível atual: <b>${ex.nivel} · ${esc(ex.nomes[ex.nivel-1])}</b></p>
  ${ex.custo!==null?`<p class="mut">Próximo: ${esc(ex.nomes[ex.nivel])} · custo ${brl(ex.custo)}</p>${aviso(E.estrutura)}<button class="btn y" id="dr-est" ${!ativo||E.estrutura>0?'disabled':''}>Solicitar obra</button>`:'<p class="hl">Estrutura no nível máximo! 🌟</p>'}</div>
 </div>`}
async function reuniao(body,titulo){if(OCUP)return;OCUP=true;const m=$('#dr-modal');
 m.innerHTML=`<div class="dr-mh"><h3>${esc(titulo)}</h3><button class="btn d s" data-fechar>Fechar</button></div><div class="dr-mb">${cena([['voce',EU()],['presidente',mem('presidente')],['financeiro',mem('financeiro')],['futebol',mem('futebol')]],'dr-mp')}<div class="dr-chat" id="dr-mchat"></div><div id="dr-mres"></div></div>`;
 m.showModal();let r;
 try{r=await api('diretoria/reuniao.php',{method:'POST',body})}catch(e){m.close();toast(e.message,'ruim');OCUP=false;return}
 await tocar(r.acao.falas,$('#dr-mchat'),$('#dr-mp'));const a=r.acao;
 const T={orcamento:{APROVADO:'Orçamento aprovado',PARCIAL:'Aprovado em parte',NEGADO:'Pedido negado'},metas:{APROVADO:'Meta alterada',NEGADO:'Proposta recusada'},estrutura:{APROVADO:'Obra aprovada',NEGADO:'Obra adiada'}}[a.reuniao];
 const cl=a.veredito==='APROVADO'?'ok':a.veredito==='PARCIAL'?'meio':'mau';
 let info='';if(a.reuniao==='orcamento'&&a.valor>0)info=`<b class="hl" id="dr-mv">+ R$ 0,00</b> <span class="mut">no caixa</span>`;else if(a.reuniao==='estrutura'&&a.valor>0)info=`<b>− ${brl(a.valor)}</b> <span class="mut">investidos na obra</span>`;else if(a.reuniao==='metas'&&a.veredito==='APROVADO')info=`<span class="mut">Nova recompensa:</span> <b class="hl">${brl(a.valor)}</b>`;
 $('#dr-mres').innerHTML=`<div class="dr-fecho"><span class="dr-carimbo ${cl}">${T[a.veredito]}</span><div class="info">${info}<span class="mut">Confiança ${a.delta>0?'+':''}${a.delta}</span></div></div>`;
 if(a.reuniao==='orcamento'&&a.valor>0){contar($('#dr-mv'),0,a.valor,1000,v=>'+ '+brl(v));if(a.veredito!=='NEGADO')moedas($('.dr-carimbo'))}
 flutuar(a.delta);S=r;pintarTopo();OCUP=false;vista()}

function vObjetivos(){const pend=S.bonus_pendente;
 return `${pend>0?`<div class="card dr-in" style="border-color:#a3e63588;margin-bottom:14px"><div class="row sp" style="flex-wrap:wrap"><div><h3>💰 Bônus liberados</h3><span class="mut">A diretoria reconhece os objetivos cumpridos.</span></div><div class="row"><b class="big hl">${brl(pend)}</b><button class="btn" data-res="todos">Resgatar tudo</button></div></div></div>`:''}
 <div class="dr-lista">${S.objetivos.map((o,i)=>`<div class="card dr-obj ${o.estado} dr-in" style="--i:${i}"><div class="ico">${ICO[o.codigo]||'🎯'}</div>
  <div><h4>${esc(o.titulo)}</h4><span class="mut">${esc(o.texto)}</span><div class="dr-barra"><i data-w="${o.pct}" style="background:${o.estado==='FALHOU'?'#f87171':'linear-gradient(90deg,#a3e635,#22ff00)'}"></i></div></div>
  <div class="col" style="align-items:flex-end;gap:6px"><span class="dr-est ${o.estado}">${ESTADO[o.estado]}</span><b class="${o.estado==='FALHOU'?'mut':'hl'}">${brl(o.recompensa)}</b>${o.estado==='CONCLUIDO'?`<button class="btn s" data-res="${o.id}">Resgatar</button>`:''}</div></div>`).join('')}</div>`}
async function resgatar(id,btn){if(OCUP)return;OCUP=true;let r;
 try{r=await api('diretoria/resgatar.php',{method:'POST',body:{id}})}catch(e){toast(e.message,'ruim');OCUP=false;return}
 moedas(btn);toast('+'+brl(r.acao.valor)+' no caixa do clube','bom');S=r;pintarTopo();OCUP=false;vista()}

function vFinancas(){const ex=S.diretoria.estrutura;
 return `<div class="grid g2"><div class="card dr-in"><span class="mut">Caixa do clube</span><div class="dr-saldo">${brl(S.clube.saldo)}</div>
  <p class="mut">Cada jogo em casa rende bilheteria (cresce com a estrutura e a torcida) e cada vitória rende um prêmio. Estrutura atual: nível ${ex} · ${esc(S.diretoria.estrutura_nome)}.</p>
  <div class="row"><button class="btn y s" data-aba="reunioes">Pedir orçamento</button><a class="btn d s" href="mercado.php">Ir ao mercado</a></div></div>
  <div class="card dr-in" style="--i:1"><h3>Movimentações</h3>${S.financas.length?S.financas.map((f,i)=>`<div class="dr-mov" style="--i:${i}"><span>${esc(f.descricao)}<br><small class="mut">${esc(f.criada_em)}</small></span><span class="v ${f.valor>=0?'pos':'neg'}">${f.valor>=0?'+':'−'} ${brl(Math.abs(f.valor))}</span></div>`).join(''):'<p class="mut">Nenhuma movimentação ainda. Jogue partidas para gerar receita.</p>'}</div></div>`}

function vMensagens(){if(!S.mensagens.length)return '<div class="card mut">Nenhuma mensagem.</div>';
 return `<div class="dr-lista">${S.mensagens.map((m,i)=>`<div class="dr-msg ${m.tom} ${m.lida?'':'nova'}" style="--i:${Math.min(i,12)}"><div>${mem(m.remetente)?avatar(mem(m.remetente),40):''}</div><div><h4>${esc(m.titulo)}${m.lida?'':'<span class="dr-novo">NOVA</span>'}</h4><p>${esc(m.texto)}</p><small>${esc(mem(m.remetente)?mem(m.remetente).nome+' · ':'')}${esc(m.criada_em)}</small></div></div>`).join('')}</div>`}
async function lerTudo(){if(!S.nao_lidas||LIDAS)return;LIDAS=true;await sleep(1500);try{await api('diretoria/ler.php',{method:'POST',body:{}})}catch(e){}
 window.zerarAviso&&zerarAviso('d');S.nao_lidas=0;S.mensagens.forEach(m=>m.lida=1);if(ABA==='mensagens')$$('.dr-msg.nova').forEach(e=>{e.classList.remove('nova');const n=e.querySelector('.dr-novo');n&&n.remove()});pintarTopo();LIDAS=false}

function vContrato(){const d=S.diretoria,de=S.desempenho,ativo=d.status==='ATIVA';
 return `<div class="grid g2"><div class="card dr-in"><h3>Seu contrato</h3><div class="dr-lista" style="margin-top:10px">
  <div class="dr-chipinfo"><span class="mut">Situação</span><b>${ativo?'Em vigor':d.status==='DEMITIDO'?'Demitido':'Demissão pedida'}</b></div>
  <div class="dr-chipinfo"><span class="mut">Meta</span><b>${esc(S.meta.nome)}</b></div>
  <div class="dr-chipinfo"><span class="mut">Confiança</span><b style="color:${corConf(d.confianca)}">${d.confianca}%</b></div>
  <div class="dr-chipinfo"><span class="mut">Jogos / V-E-D</span><b>${de.jogos} · ${de.vitorias}-${de.empates}-${de.derrotas}</b></div></div>
  <p class="mut" style="margin-top:12px">Se a confiança cair demais, a diretoria dá um ultimato de 3 jogos. Sem reação, você é demitido.</p></div>
  <div class="card dr-perigo dr-in" style="--i:1"><h3>⚠️ Zona de perigo</h3><p class="mut">Não está satisfeito? Você pode pedir demissão. A diretoria pode tentar convencer você a ficar, e sair encerra esta carreira.</p>
  <button class="btn" style="background:var(--mau)" id="dr-dem" ${ativo?'':'disabled'}>Pedir demissão</button></div></div>`}
async function demissao(){if(OCUP)return;OCUP=true;const m=$('#dr-modal');
 m.innerHTML=`<div class="dr-mh"><h3>Pedir demissão</h3><button class="btn d s" data-fechar>Fechar</button></div><div class="dr-mb">${cena([['voce',EU()],['presidente',mem('presidente')]],'dr-mp')}<div class="dr-chat" id="dr-mchat"></div><div id="dr-mres"></div></div>`;m.showModal();
 let r;try{r=await api('diretoria/demissao.php',{method:'POST',body:{acao:'pedir'}})}catch(e){m.close();toast(e.message,'ruim');OCUP=false;return}
 await tocar(r.acao.falas,$('#dr-mchat'),$('#dr-mp'));const of=r.acao.oferta;
 $('#dr-mres').innerHTML=`<div class="dr-fecho">${of!==null?`<button class="btn" data-dem="aceitar_oferta">Aceitar e ficar (+${brl(of)})</button>`:'<button class="btn d" data-fechar>Voltar atrás</button>'}<button class="btn" style="background:var(--mau)" data-dem="confirmar">Confirmar saída</button></div>`;OCUP=false}
async function demAcao(acao){if(OCUP)return;OCUP=true;const m=$('#dr-modal');let r;
 try{r=await api('diretoria/demissao.php',{method:'POST',body:{acao}})}catch(e){toast(e.message,'ruim');OCUP=false;return}
 $('#dr-mres').innerHTML='';await tocar(r.acao.falas,$('#dr-mchat'),$('#dr-mp'));
 if(r.acao.etapa==='FICOU'){moedas($('#dr-mres')||m);toast('+'+brl(r.acao.valor)+' no caixa. Você ficou!','bom');await sleep(700);m.close()}
 else{await sleep(600);m.close()}
 S=r;pintarTopo();OCUP=false;vista();fim()}

/* ---------- tela de fim de contrato ---------- */
function fim(){$('#dr-fim')&&$('#dr-fim').remove();const d=S.diretoria;if(d.status==='ATIVA')return;
 const dem=d.status==='DEMITIDO',de=S.desempenho,p=mem('presidente');
 const e=document.createElement('div');e.id='dr-fim';e.className='dr-fim '+(dem?'':'saiu');
 e.innerHTML=`<div class="dr-fim-card dr">${avatar(p,84)}<h1>${dem?'Você foi demitido':'Demissão aceita'}</h1><div class="mut">${esc(S.clube.nome)} · ${esc(d.motivo_saida||'')}</div>
 <div class="dr-carta">“${dem?'Agradecemos pelos serviços prestados, mas a diretoria decidiu seguir um novo caminho. Desejamos sorte na sua carreira.':'Respeitamos a sua decisão e agradecemos pelo tempo aqui. As portas do clube estarão sempre abertas.'}”<br><small class="mut" style="font-style:normal">${esc(p.nome)}, presidente</small></div>
 <div class="dr-resumo"><div><b>${de.jogos}</b><small>Jogos</small></div><div><b>${de.vitorias}</b><small>Vitórias</small></div><div><b>${de.posicao}º</b><small>Posição</small></div><div><b>${d.confianca}%</b><small>Confiança</small></div></div>
 <div class="row" style="flex-wrap:wrap;justify-content:center"><button class="btn y" id="dr-nova">Iniciar nova carreira</button><button class="btn d" id="dr-ver">Ver histórico</button></div></div>`;
 document.body.appendChild(e)}

/* ---------- navegação ---------- */
function vista(){const v=$('#dr-v');if(!v)return;const f={visao:vVisao,conversar:vConversar,reunioes:vReunioes,objetivos:vObjetivos,financas:vFinancas,mensagens:vMensagens,contrato:vContrato}[ABA];
 v.innerHTML=f();pintarTopo();
 if(ABA==='visao')posVisao();if(ABA==='conversar')posConversar();if(ABA==='objetivos')requestAnimationFrame(()=>$$('.dr-barra i[data-w]').forEach(i=>i.style.width=i.dataset.w+'%'));if(ABA==='mensagens')lerTudo()}
function abrir(a){if(!ABAS.some(x=>x[0]===a))a='visao';ABA=a;TOPICO=null;history.replaceState(null,'','#'+a);vista()}

function eventos(){document.addEventListener('click',async e=>{const t=e.target.closest('button,[data-aba],[data-fechar]');if(!t)return;
 if(t.dataset.fechar!==undefined){$('#dr-modal').close();return}
 if(t.dataset.aba){abrir(t.dataset.aba);return}
 if(t.dataset.top){TOPICO=TOPICO===t.dataset.top?null:t.dataset.top;$$('.dr-topico').forEach(b=>b.classList.toggle('on',b.dataset.top===TOPICO));$('#dr-ops').innerHTML=opcoes();return}
 if(t.dataset.conv){const [a,b]=t.dataset.conv.split('|');conversar(a,b);return}
 if(t.dataset.tier){$$('.dr-tier[data-tier]').forEach(b=>b.classList.toggle('on',b===t));return}
 if(t.id==='dr-orc'){const n=+($('.dr-tier.on[data-tier]')||{dataset:{tier:1}}).dataset.tier;reuniao({tipo:'orcamento',nivel:n},'Reunião de orçamento');return}
 if(t.dataset.meta){reuniao({tipo:'metas',nivel:+t.dataset.meta},'Reunião de metas');return}
 if(t.id==='dr-est'){reuniao({tipo:'estrutura'},'Reunião de estrutura');return}
 if(t.dataset.res){resgatar(t.dataset.res==='todos'?'todos':+t.dataset.res,t);return}
 if(t.id==='dr-dem'){demissao();return}
 if(t.dataset.dem){demAcao(t.dataset.dem);return}
 if(t.id==='dr-ver'){$('#dr-fim').remove();return}
 if(t.id==='dr-nova'){t.disabled=true;try{await api('diretoria/demissao.php',{method:'POST',body:{acao:'encerrar'}});location.href='carreira.php'}catch(err){toast(err.message,'ruim');t.disabled=false}}
});
 $('#dr-tabs')&&0}

async function iniciar(){await header();const raiz=R();
 try{S=await api('diretoria/estado.php')}catch(e){raiz.innerHTML=`<div class="card"><h3>Diretoria</h3><p class="mut">${esc(e.message)}</p><a class="btn y" href="carreira.php">Ir para Carreira</a></div>`;return}
 const h=location.hash.slice(1);if(ABAS.some(x=>x[0]===h))ABA=h;
 raiz.className='dr';raiz.innerHTML=montarTopo();
 const m=document.createElement('dialog');m.id='dr-modal';m.className='dr-modal';document.body.appendChild(m);
 eventos();vista();fim()}
return {iniciar}})();
