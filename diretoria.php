<?php require __DIR__.'/inc/layout.php'; topo('Diretoria','diretoria.php'); ?>
<style>
.bd{--ok:#a3e635;--md:#facc15;--ru:#f87171;max-width:1100px;margin:0 auto}
@keyframes bdUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes bdPop{0%{transform:scale(2) rotate(-14deg);opacity:0}60%{transform:scale(.94) rotate(-6deg);opacity:1}100%{transform:scale(1) rotate(-6deg)}}
@keyframes bdDot{0%,80%,100%{opacity:.25}40%{opacity:1}}
@keyframes bdCoin{to{transform:translate(var(--dx),var(--dy)) rotate(540deg);opacity:0}}
.bd-in{animation:bdUp .5s both;animation-delay:calc(var(--i,0)*70ms)}
.bd-hero{position:relative;overflow:hidden;border:1px solid #243049;border-radius:18px;padding:24px;margin-bottom:16px;
 background:radial-gradient(circle at 12% 0,#1d3a1d 0,transparent 45%),radial-gradient(circle at 100% 100%,#2a1f4d 0,transparent 50%),linear-gradient(135deg,#0f172a,#0b1220);
 display:grid;grid-template-columns:auto 1fr auto;gap:22px;align-items:center}
.bd-hero:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(90deg,transparent 0 60px,#ffffff05 60px 61px);pointer-events:none}
.bd-hero h2{font-size:28px;letter-spacing:-.5px}
.bd-chip{display:inline-block;margin-top:8px;padding:4px 12px;border-radius:99px;font-size:12px;font-weight:800;background:#ffffff14;border:1px solid currentColor}
.bd-gauge{position:relative;width:130px;height:130px}
.bd-gauge svg{transform:rotate(-90deg);width:100%;height:100%}
.bd-gauge circle{fill:none;stroke-width:10;stroke-linecap:round}
.bd-gauge .bg{stroke:#1e293b}
.bd-gauge .fg{transition:stroke-dashoffset 1s cubic-bezier(.2,.8,.2,1),stroke .6s}
.bd-gv{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
.bd-gv b{font-size:30px;line-height:1}.bd-gv small{font-size:10px;letter-spacing:.1em;text-transform:uppercase;opacity:.7}
.bd-kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
.bd-kpi{background:linear-gradient(160deg,#131c30,#0e1524);border:1px solid #1f2a3d;border-radius:14px;padding:16px;position:relative;overflow:hidden}
.bd-kpi:after{content:attr(data-ico);position:absolute;right:10px;bottom:-8px;font-size:52px;opacity:.1}
.bd-kpi small{color:var(--mut);text-transform:uppercase;letter-spacing:.08em;font-size:11px}
.bd-kpi b{display:block;font-size:24px;margin-top:4px}
.bd-tabs{display:flex;gap:6px;background:#0d1423;border:1px solid #1f2a3d;border-radius:14px;padding:5px;margin-bottom:16px;overflow:auto}
.bd-tab{flex:1;text-align:center;padding:11px 14px;border-radius:10px;cursor:pointer;font-weight:700;color:var(--mut);white-space:nowrap;transition:.2s}
.bd-tab:hover{color:#fff;background:#ffffff0a}
.bd-tab.on{background:linear-gradient(135deg,#a3e635,#22ff00);color:#0b0f1a}
.bd-badge{background:var(--ru);color:#fff;font-size:11px;border-radius:99px;padding:1px 7px;margin-left:6px}
.bd-box{background:linear-gradient(160deg,#131c30,#0e1524);border:1px solid #1f2a3d;border-radius:16px;padding:20px}
.bd-box h3{font-size:18px;margin-bottom:4px}
.bd-av{flex:0 0 46px;height:46px;border-radius:50%;display:grid;place-items:center;font-weight:900;color:#fff;border:2px solid #ffffff30;background:linear-gradient(135deg,#1e293b,#334155)}
.bd-av.PR{background:linear-gradient(135deg,#7f1d1d,#c8102e)}.bd-av.DF{background:linear-gradient(135deg,#4c1d95,#8b5cf6)}.bd-av.EU{background:linear-gradient(135deg,#14532d,#22c55e)}
.bd-msg{display:flex;gap:14px;padding:14px 16px;margin-bottom:10px;border-radius:14px;background:#101829;border:1px solid #1f2a3d;border-left:4px solid #64748b}
.bd-msg.bom{border-left-color:var(--ok)}.bd-msg.ruim{border-left-color:var(--ru)}
.bd-msg.nova{background:#16233b;box-shadow:0 0 0 1px #a3e63540}
.bd-de{font-size:11px;letter-spacing:.08em;text-transform:uppercase;opacity:.65}
.bd-novo{background:var(--ok);color:#111;font-size:10px;font-weight:900;padding:2px 6px;border-radius:99px;margin-left:8px}
.bd-vazio{text-align:center;padding:40px;color:var(--mut)}.bd-vazio span{font-size:40px;display:block}
.bd-cena{display:grid;grid-template-columns:1fr auto 1fr;gap:16px;align-items:center;margin:16px 0;padding:18px;border-radius:14px;background:linear-gradient(180deg,#0b1322,#0f1b30);border:1px solid #1f2a3d}
.bd-pes{text-align:center;transition:.3s}.bd-pes .bd-av{width:64px;height:64px;margin:0 auto 6px;font-size:20px}
.bd-pes small{display:block;color:var(--mut)}
.bd-pes.fala .bd-av{box-shadow:0 0 0 4px #a3e63555;transform:scale(1.08)}
.bd-vs{font-size:26px}
.bd-chat{min-height:60px;display:flex;flex-direction:column;gap:8px;margin-bottom:12px}
.bd-bol{max-width:85%;padding:10px 14px;border-radius:14px;background:#1e293b;animation:bdUp .3s both}
.bd-bol.dir{align-self:flex-end;background:#14532d}.bd-bol b{display:block;font-size:11px;opacity:.65;text-transform:uppercase;letter-spacing:.06em}
.bd-bol i{display:inline-block;width:6px;height:6px;border-radius:50%;background:#fff;margin-right:3px;animation:bdDot 1s infinite}
.bd-bol i:nth-child(2){animation-delay:.2s}.bd-bol i:nth-child(3){animation-delay:.4s}
.bd-valor{display:flex;align-items:center;gap:10px;background:#0a1020;border:2px solid #2a3a5a;border-radius:14px;padding:6px 16px;transition:.2s}
.bd-valor:focus-within{border-color:var(--ok);box-shadow:0 0 18px #a3e63530}
.bd-valor span{font-size:22px;font-weight:900;color:var(--ok)}
.bd-valor input{flex:1;min-width:0;background:none;border:0;outline:0;color:#fff;font-size:30px;font-weight:900;padding:8px 0}
.bd-atalhos{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0}
.bd-atalho{padding:7px 14px;border-radius:99px;border:1px solid #2a3a5a;background:#0f172a;cursor:pointer;font-weight:700;font-size:13px;transition:.2s}
.bd-atalho:hover{border-color:var(--ok);color:var(--ok)}
.bd-chance{margin:14px 0}.bd-chance .l{display:flex;justify-content:space-between;font-weight:700}
.bd-barra{height:14px;border-radius:99px;background:#1e293b;overflow:hidden;margin-top:6px}
.bd-barra i{display:block;height:100%;width:0;border-radius:99px;transition:width .5s,background .5s}
.bd-go{width:100%;padding:15px;font-size:16px;font-weight:900;border:0;border-radius:12px;cursor:pointer;color:#0b0f1a;background:linear-gradient(135deg,#facc15,#f59e0b);transition:.2s}
.bd-go:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 22px #facc1540}.bd-go:disabled{opacity:.45;cursor:default}
.bd-carimbo{display:inline-block;font-size:30px;font-weight:900;letter-spacing:.06em;padding:6px 20px;border:4px solid;border-radius:10px;transform:rotate(-6deg);animation:bdPop .5s both}
.bd-carimbo.ok{color:var(--ok)}.bd-carimbo.no{color:var(--ru)}
.bd-fecho{display:flex;align-items:center;gap:18px;flex-wrap:wrap;margin-top:8px}
.bd-moeda{position:fixed;z-index:99;width:14px;height:14px;border-radius:50%;background:radial-gradient(circle at 30% 30%,#fff7b0,#facc15 55%,#b45309);pointer-events:none;animation:bdCoin 1.2s ease-out forwards}
.bd-reu{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.bd-perigo{border-color:#7f1d1d;background:linear-gradient(160deg,#2a1114,#150a0d)}
.bd-toast{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:100;background:#0b1220;border:1px solid var(--ok);padding:12px 20px;border-radius:12px;font-weight:700;animation:bdUp .3s both}
.bd-toast.ruim{border-color:var(--ru)}
@media(max-width:800px){.bd-hero{grid-template-columns:1fr;text-align:center;justify-items:center}.bd-kpis,.bd-reu{grid-template-columns:1fr}.bd-cena{grid-template-columns:1fr 1fr}.bd-vs{display:none}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>

<div class="bd" id="bd">
 <section class="bd-hero bd-in">
  <div style="font-size:54px">🏛️</div>
  <div><span class="mut">Sala da presidência</span><h2>DIRETORIA</h2><span class="bd-chip" id="chip">—</span></div>
  <div class="bd-gauge"><svg viewBox="0 0 120 120"><circle class="bg" cx="60" cy="60" r="52"/><circle class="fg" id="gf" cx="60" cy="60" r="52" stroke-dasharray="326.7" stroke-dashoffset="326.7"/></svg>
   <div class="bd-gv"><b id="gn">0</b><small>Confiança</small></div></div>
 </section>
 <div class="bd-kpis">
  <div class="bd-kpi bd-in" style="--i:1" data-ico="💰"><small>Caixa do clube</small><b class="hl" id="cx">—</b></div>
  <div class="bd-kpi bd-in" style="--i:2" data-ico="⏱️"><small>Próxima audiência</small><b id="esp">—</b></div>
  <div class="bd-kpi bd-in" style="--i:3" data-ico="✉️"><small>Mensagens novas</small><b id="nl">0</b></div>
 </div>
 <div class="bd-tabs" id="tb"></div>
 <div id="v"></div>
</div>

<script>
let E=null,ABA='Mensagens',OCUP=false;
const ABAS=[['Mensagens','✉️ Mensagens'],['Solicitar verba','💶 Solicitar verba'],['Reunião','🤝 Reunião'],['Demissão','🚪 Demissão']];
const QUEM={presidente:['PR','Presidente'],financeiro:['DF','Diretor financeiro']};
const cor=v=>v>=65?'#a3e635':v>=40?'#facc15':'#f87171';
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
const chance=v=>Math.max(3,Math.min(90,Math.round(E.confianca-v/1e3*E.fator)));
function toast(t,ruim){const e=document.createElement('div');e.className='bd-toast'+(ruim?' ruim':'');e.textContent=t;document.body.appendChild(e);setTimeout(()=>e.remove(),3500)}
function moedas(el){const r=el.getBoundingClientRect();for(let i=0;i<18;i++){const m=document.createElement('i');m.className='bd-moeda';m.style.left=(r.left+r.width/2)+'px';m.style.top=(r.top+r.height/2)+'px';m.style.setProperty('--dx',(Math.random()*260-130)+'px');m.style.setProperty('--dy',(-80-Math.random()*160)+'px');m.style.animationDelay=(i*25)+'ms';document.body.appendChild(m);setTimeout(()=>m.remove(),1500)}}
async function digitar(el,t){for(let i=1;i<=t.length;i++){el.textContent=t.slice(0,i);await sleep(14)}}
async function falar(falas,chat,cena){for(const f of falas){const eu=f.q==='eu',p=cena&&cena.querySelector(`[data-q="${f.q}"]`);
 const b=document.createElement('div');b.className='bd-bol '+(eu?'dir':'');b.innerHTML=`<b>${esc(f.nome)}</b><span><i></i><i></i><i></i></span>`;chat.appendChild(b);
 if(p)p.classList.add('fala');await sleep(650);const s=b.querySelector('span');s.textContent='';await digitar(s,f.t);if(p)p.classList.remove('fala');await sleep(300)}}
function cena(a,b){const p=(k,av,n,c)=>`<div class="bd-pes" data-q="${k}"><div class="bd-av ${av}">${av}</div><b>${n}</b><small>${c}</small></div>`;
 return `<div class="bd-cena" id="cena">${p('eu','EU','Você','Treinador')}<div class="bd-vs">⚖️</div>${p(a[0],a[1],a[2],a[3])}</div>`}

function info(){const c=E.confianca,f=$('#gf');f.style.strokeDashoffset=326.7*(1-c/100);f.style.stroke=cor(c);$('#gn').textContent=c+'%';
 const ch=$('#chip');ch.textContent=c>=80?'Apoio total':c>=60?'Situação estável':c>=40?'Em observação':'Pressionado';ch.style.color=cor(c);
 $('#cx').textContent=brl(E.saldo);$('#esp').textContent=E.espera>0?E.espera+'s':'Disponível';$('#nl').textContent=E.nao_lidas;const s=$('#saldo');if(s)s.textContent=brl(E.saldo)}
function tabs(){$('#tb').innerHTML=ABAS.map(([k,n])=>`<div class="bd-tab${k===ABA?' on':''}" data-aba="${k}">${n}${k==='Mensagens'&&E.nao_lidas?`<span class="bd-badge">${E.nao_lidas}</span>`:''}</div>`).join('')}

function vMsgs(){return E.mensagens.length?E.mensagens.map((m,i)=>{const q=QUEM[m.remetente]||['DR','Diretoria'];
 return `<div class="bd-msg bd-in ${m.tom} ${m.lida?'':'nova'}" style="--i:${Math.min(i,10)}"><div class="bd-av ${q[0]}">${q[0]}</div><div><div class="bd-de">${q[1]} · ${esc(m.quando)}${m.lida?'':'<span class="bd-novo">NOVA</span>'}</div><b>${esc(m.titulo)}</b><p style="margin:4px 0 0">${esc(m.texto)}</p></div></div>`}).join(''):'<div class="bd-box bd-vazio"><span>📭</span>Nenhuma mensagem ainda. Jogue partidas para a diretoria se manifestar.</div>'}

function vVerba(){const bloq=E.espera>0;
 return `<div class="bd-box bd-in"><h3>💶 Solicitar verba à diretoria</h3><p class="mut" style="margin:0">Digite exatamente quanto você quer. A diretoria decide: <b>aceita</b> ou <b>recusa</b>. Quanto maior o pedido e menor a confiança, menor a chance.</p>
 ${cena(['financeiro','DF','Diretor financeiro','Diretoria'])}
 <div class="bd-chat" id="chat"></div>
 <div class="bd-valor"><span>R$</span><input id="val" type="text" inputmode="numeric" placeholder="0" autocomplete="off"></div>
 <div class="bd-atalhos">${[1,2,5,10,20].map(m=>`<span class="bd-atalho" data-q="${m*1e3}">+${m} mil</span>`).join('')}<span class="bd-atalho" data-q="0">limpar</span></div>
 <p class="mut" style="margin:0" id="lim">Aceito entre ${brl(E.vmin)} e ${brl(E.vmax)}.</p>
 <div class="bd-chance"><div class="l"><span>Chance de aprovação</span><span id="ch">—</span></div><div class="bd-barra"><i id="chb"></i></div></div>
 <div id="fecho"></div>
 <button class="bd-go" id="env" ${bloq?'disabled':''}>${bloq?'Aguarde a próxima audiência':'Enviar pedido à diretoria'}</button></div>`}
function lerVal(){return +(($('#val')||{value:''}).value.replace(/\D/g,''))||0}
function atualizaChance(){const v=lerVal(),ok=v>=E.vmin&&v<=E.vmax,c=ok?chance(v):0,b=$('#chb');
 $('#ch').textContent=ok?c+'%':'—';b.style.width=c+'%';b.style.background=cor(c);
 $('#lim').style.color=(v&&!ok)?'#f87171':'';$('#env').disabled=!ok||E.espera>0||OCUP}
function vReu(){return `<div class="bd-reu"><div class="bd-box bd-in"><div style="font-size:34px">📋</div><h3>Apresentar planejamento</h3><p class="mut">Seguro: boa chance de ganhar confiança.</p><button class="btn y" data-top="planejamento" ${E.espera>0?'disabled':''}>Marcar reunião</button></div>
 <div class="bd-box bd-in" style="--i:1"><div style="font-size:34px">🔥</div><h3>Cobrar mais investimento</h3><p class="mut">Arriscado: ganha mais se der certo, perde mais se der errado.</p><button class="btn y" data-top="cobrar" ${E.espera>0?'disabled':''}>Marcar reunião</button></div></div><div id="fecho" style="margin-top:14px"></div>`}
function vDem(){return `<div class="bd-box bd-perigo bd-in"><div style="font-size:34px">⚠️</div><h3>Pedir demissão do clube</h3><p class="mut">Você deixa o clube e esta carreira é encerrada. Não dá para desfazer.</p><button class="btn" style="background:#f87171" id="dem">Pedir demissão</button></div>`}

function show(){tabs();$('#v').innerHTML={'Mensagens':vMsgs,'Solicitar verba':vVerba,'Reunião':vReu,'Demissão':vDem}[ABA]();info();if(ABA==='Solicitar verba')atualizaChance();
 if(ABA==='Mensagens'&&E.nao_lidas)setTimeout(async()=>{if(ABA!=='Mensagens')return;try{await api('diretoria/acao.php',{method:'POST',body:{acao:'ler'}});E.nao_lidas=0;window.zerarAviso&&zerarAviso('d');E.mensagens.forEach(m=>m.lida=1);tabs();info()}catch(e){}},2500)}

document.addEventListener('input',e=>{if(e.target.id==='val'){const n=lerVal();e.target.value=n?n.toLocaleString('pt-BR'):'';atualizaChance()}});
document.addEventListener('click',async e=>{
 const t=e.target.closest('[data-aba],[data-top],[data-q].bd-atalho,#env,#dem');if(!t||!E||OCUP)return;
 if(t.dataset.aba){ABA=t.dataset.aba;return show()}
 if(t.classList.contains('bd-atalho')){const q=+t.dataset.q,n=q?lerVal()+q:0;$('#val').value=n?n.toLocaleString('pt-BR'):'';return atualizaChance()}
 let b,tit;
 if(t.id==='env'){b={acao:'verba',valor:lerVal()}}
 else if(t.dataset.top){b={acao:'reuniao',topico:t.dataset.top}}
 else{if(!confirm('Pedir demissão encerra esta carreira. Confirmar?'))return;b={acao:'demissao'}}
 OCUP=true;t.disabled=true;
 try{
  const r=await api('diretoria/acao.php',{method:'POST',body:b});
  if(r.demitido){toast(r.mensagem);setTimeout(()=>location.href='carreira.php',2000);return}
  if(b.acao==='verba'){
   const chat=$('#chat'),c=$('#cena'),v=b.valor;chat.innerHTML='';
   await falar([{q:'eu',nome:'Você',t:`Preciso reforçar o elenco. Peço uma verba de ${brl(v)}.`},{q:'financeiro',nome:'Diretor financeiro',t:'Vamos analisar o pedido com a presidência...'}],chat,c);await sleep(500);
   const ok=r.veredito==='APROVADO';
   await falar([{q:'financeiro',nome:'Diretor financeiro',t:ok?'Fizemos as contas e conseguimos liberar o valor integral. Use bem.':'Não será possível liberar esse valor agora. O orçamento está comprometido.'}],chat,c);
   $('#fecho').innerHTML=`<div class="bd-fecho"><span class="bd-carimbo ${ok?'ok':'no'}">${ok?'APROVADO':'NEGADO'}</span><div>${ok?`<b class="hl">+ ${brl(r.valor)}</b> no caixa`:'<span class="mut">Apresente resultados e tente de novo.</span>'}</div></div>`;
   if(ok)moedas($('.bd-carimbo'));
   E=r;info();tabs();OCUP=false;atualizaChance();const bt=$('#env');if(bt){bt.disabled=true;bt.textContent='Aguarde a próxima audiência'}
  }else{E=r;OCUP=false;show();const f=$('#fecho');if(f)f.innerHTML=`<div class="bd-box">${esc(r.mensagem)}</div>`;toast(r.mensagem)}
 }catch(err){OCUP=false;t.disabled=false;toast(err.message,true)}
});
(async()=>{await header();
 try{E=await api('diretoria/acao.php',{method:'POST',body:{acao:'estado'}});show();
  setInterval(()=>{if(E.espera>0){E.espera--;info();if(E.espera===0&&ABA==='Solicitar verba'&&!OCUP){const b=$('#env');if(b)b.textContent='Enviar pedido à diretoria';atualizaChance()}}},1000)}
 catch(err){$('#v').innerHTML=`<div class="bd-box">${esc(err.message)}<br><br><a class="btn y" href="carreira.php">Ir para Carreira</a></div>`}})();
</script>
<?php rodape();