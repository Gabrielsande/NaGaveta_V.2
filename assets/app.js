async function api(path,{method='GET',body,query}={}){
  const q=query?'?'+new URLSearchParams(query):'';
  const r=await fetch(path+q,{method,credentials:'same-origin',headers:body?{'Content-Type':'application/json'}:{},body:body?JSON.stringify(body):undefined});
  let d={};try{d=await r.json()}catch(e){}
  if(r.status===503&&d.manutencao){document.body.innerHTML='<div style="min-height:100vh;display:grid;place-content:center;text-align:center;gap:10px;background:#0b0f1a;color:#fff;font-family:system-ui"><div style="font-size:70px">🛠️</div><h1>Em manutenção</h1><p style="opacity:.7">'+esc(d.erro)+'</p></div>';throw new Error(d.erro)}
  if(r.status===401&&document.body.dataset.auth!=='public'){location.href='index.php';throw new Error('Não autenticado.')}
  if(!r.ok||d.sucesso===false){const e=new Error(d.erro||'Erro inesperado.');e.status=r.status;throw e}
  if(path==='ao_vivo/finalizar.php')setTimeout(checarPenaltis,1500);
  return d}
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const brl=v=>'R$ '+Number(v).toLocaleString('pt-BR',{minimumFractionDigits:2});
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function header(){
  try{const m=await api('me.php');
    if(m.usuario.admin&&$('.nav')&&!$('.nav a[href="admin.php"]'))$('.nav').insertAdjacentHTML('beforeend','<a href="admin.php">Admin</a>');const a=$('#av');if(a)a.textContent=m.usuario.nome.split(' ').map(p=>p[0]).slice(0,2).join('').toUpperCase();
       try{const c=(await api('carreira/atual.php')).carreira;window.EQUIPE={id:c.equipe_id,saldo:c.saldo};const tp=$('#temp');if(tp&&c.numero){tp.textContent='Temporada '+c.numero+' · '+c.ano;tp.style.display=''}if(/\/(partidas|resultados|carreira|tecnico)\.php/.test(location.pathname))setTimeout(()=>checarTrofeus(c),700);}catch(e){window.EQUIPE=null}
    const sd=$('#saldo');if(sd)sd.textContent=brl(EQUIPE?EQUIPE.saldo:0);
    if(!m.usuario.admin)api('avisos.php').then(x=>{const a=x.aviso;if(!a||localStorage.getItem('av'+a.id))return;const b=document.createElement('div');b.className='card';b.style.cssText='border-left:4px solid #facc15;margin:12px 16px;display:flex;gap:12px;align-items:flex-start;justify-content:space-between';b.innerHTML='<div><b>📢 '+esc(a.titulo)+'</b><p style="margin:4px 0 0">'+esc(a.texto)+'</p></div><button class="btn d s">OK</button>';b.querySelector('button').onclick=()=>{localStorage.setItem('av'+a.id,1);b.remove()};const mn=$('main');if(mn)mn.prepend(b)}).catch(()=>{});
    setTimeout(checarPenaltis,600);
    atualizarAvisos();
    return m.usuario}catch(err){}}
async function carreira(){try{return (await api('carreira/atual.php')).carreira}catch(e){
  const m=$('#main-msg')||$('main');m.insertAdjacentHTML('afterbegin','<div class="card msg">'+esc(e.message)+'</div>');return null}}
async function sair(){await api('logout.php',{method:'POST'});location.href='index.php'}                  
const CORES={NOV:['#f5c400','#111111'],JUV:['#00784a','#ffffff'],VIL:['#d71920','#ffffff'],FOR:['#1c4a9c','#d71920'],CRI:['#f5c400','#111111'],ACG:['#d71920','#111111'],CRB:['#d71920','#ffffff'],GOI:['#006b3f','#ffffff'],SPT:['#c8102e','#111111'],OPE:['#111111','#ffffff'],SBE:['#f5c400','#111111'],BSP:['#d71920','#ffffff'],ATH:['#111111','#ffffff'],CUI:['#f5c400','#00784a'],NAU:['#c8102e','#ffffff'],CEA:['#111111','#ffffff'],AVA:['#1e4fa3','#ffffff'],LON:['#5bb8e8','#ffffff'],AMG:['#00843d','#111111'],PON:['#ffffff','#111111'],FLA:['#c8102e','#111111'],COR:['#ffffff','#111111'],PAL:['#006437','#ffffff'],SAO:['#e30613','#111111'],SAN:['#ffffff','#111111'],VAS:['#111111','#ffffff'],FLU:['#7a1631','#00873e'],BOT:['#111111','#ffffff'],GRE:['#0d80bf','#111111'],INT:['#e30613','#ffffff'],CRU:['#1e4fa3','#ffffff'],CAM:['#111111','#ffffff'],BAH:['#1e4fa3','#e30613'],CAP:['#c8102e','#111111'],RBB:['#ffffff','#e30613'],VIT:['#e30613','#111111'],MIR:['#f2c200','#006437'],CFC:['#00533e','#ffffff'],REM:['#0b2a5b','#ffffff'],CHA:['#00873e','#ffffff']};
const hex=h=>{h=h.replace('#','');if(h.length===3)h=h.split('').map(c=>c+c).join('');return h};
const ink=h=>{h=hex(h);const l=(.299*parseInt(h.slice(0,2),16)+.587*parseInt(h.slice(2,4),16)+.114*parseInt(h.slice(4,6),16))/255;return l>.6?'#111111':'#ffffff'};
const cores=s=>CORES[s]||['#334155','#ffffff'];
let CUID=0;
// escudos da Série B: cores do clube [fundo, faixa, detalhe, listras verticais?]
const ESC={NOV:['#ffd100','#111111','#ffffff'],JUV:['#00874a','#ffffff','#ffffff',1],VIL:['#d71920','#ffffff','#d71920'],FOR:['#0a4ea2','#d71920','#ffffff'],CRI:['#ffd100','#111111','#ffffff'],ACG:['#d71920','#111111','#ffffff',1],CRB:['#d71920','#ffffff','#d71920',1],GOI:['#00693e','#ffffff','#00693e'],SPT:['#c8102e','#111111','#ffc20e'],OPE:['#111111','#ffffff','#111111',1],SBE:['#ffd100','#111111','#ffffff'],BSP:['#d71920','#ffffff','#111111'],ATH:['#111111','#ffffff','#111111',1],CUI:['#ffd100','#00673a','#ffffff'],NAU:['#c8102e','#ffffff','#c8102e',1],CEA:['#111111','#ffffff','#111111',1],AVA:['#0057a8','#ffffff','#0057a8',1],LON:['#4fb3e8','#ffffff','#0b3c7a',1],AMG:['#00843d','#ffffff','#111111'],PON:['#111111','#ffffff','#ffffff']};
function crest(sg,w=40){sg=sg||'';const x=ESC[sg],[a,b]=x||cores(sg),v=x&&x[3],id='cr'+(++CUID),P='M25 2 L47 8 V28 Q47 46 25 54 Q3 46 3 28 V8Z';
 return `<svg class="crest" width="${w}" height="${Math.round(w*1.12)}" viewBox="0 0 50 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="50" height="56" fill="${a}"/>${v?[9,23,37].map(p=>`<rect x="${p}" width="7" height="56" fill="${b}"/>`).join(''):''}<rect y="21" width="50" height="14" fill="${v?a:b}"/>${x?`<rect y="19" width="50" height="2.5" fill="${x[2]}"/><rect y="35" width="50" height="2.5" fill="${x[2]}"/>`:''}</g><path d="${P}" fill="none" stroke="#fff" stroke-opacity=".9" stroke-width="2.5"/><text x="25" y="32" text-anchor="middle" font-size="${sg.length>3?8:11}" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${ink(v?a:b)}">${esc(sg)}</text></svg>`}


/* ---------- troféus: desenho + animação de campeão ---------- */
function trofeuSVG(t,w=120){const L=t==='liga',id='tg'+(++CUID);
 const g=L?['#fff3a8','#f5c518','#a8730a']:['#ffffff','#cbd5e1','#64748b'],b=L?'#0a6b3a':'#1e3a8a';
 const defs=`<defs><linearGradient id="${id}" x1="0" x2="1"><stop offset="0" stop-color="${g[2]}"/><stop offset=".35" stop-color="${g[0]}"/><stop offset=".7" stop-color="${g[1]}"/><stop offset="1" stop-color="${g[2]}"/></linearGradient></defs>`;
 const F=`fill="url(#${id})"`,S=`stroke="url(#${id})" stroke-width="6" fill="none" stroke-linecap="round"`;
 const corpo=L?`<path d="M28 18H92V50Q92 86 60 94Q28 86 28 50Z" ${F}/><path d="M28 28Q4 28 10 54Q16 68 38 68M92 28Q116 28 110 54Q104 68 82 68" ${S}/><polygon points="60,34 65,48 80,48 68,57 73,71 60,62 47,71 52,57 40,48 55,48" fill="${b}" opacity=".85"/>`
  :`<path d="M38 30H82Q88 76 68 94H52Q32 76 38 30Z" ${F}/><ellipse cx="60" cy="30" rx="24" ry="6" ${F}/><path d="M40 40Q18 40 24 62Q28 72 46 70M80 40Q102 40 96 62Q92 72 74 70" ${S}/><circle cx="60" cy="14" r="13" fill="#fff" stroke="${b}" stroke-width="2"/><polygon points="60,8 66,13 64,20 56,20 54,13" fill="${b}"/>`;
 return `<svg viewBox="0 0 120 160" width="${w}" height="${Math.round(w*4/3)}">${defs}${corpo}<rect x="53" y="94" width="14" height="24" ${F}/><ellipse cx="60" cy="100" rx="13" ry="4" ${F}/><rect x="32" y="118" width="56" height="10" rx="3" ${F}/><rect x="26" y="128" width="68" height="22" rx="5" fill="${b}"/><rect x="26" y="128" width="68" height="5" rx="2" fill="#ffffff30"/><text x="60" y="144" text-anchor="middle" font-size="9" font-weight="900" fill="#fff" font-family="Inter,system-ui,sans-serif">${L?'BRASILEIRÃO':'COPA DO BRASIL'}</text></svg>`}
function trofeu(t,r){return new Promise(ok=>{
 if(!$('#tf-css')){const s=document.createElement('style');s.id='tf-css';s.textContent=`
 @keyframes tfIn{from{opacity:0}to{opacity:1}}@keyframes tfRise{0%{transform:translateY(120vh) scale(.4) rotate(-20deg)}65%{transform:translateY(-4vh) scale(1.12) rotate(4deg)}100%{transform:none}}
 @keyframes tfSpin{to{transform:translate(-50%,-50%) rotate(360deg)}}@keyframes tfGlow{50%{filter:drop-shadow(0 0 60px var(--c)) brightness(1.15)}}
 @keyframes tfFall{to{transform:translateY(110vh) rotate(720deg)}}@keyframes tfTxt{from{opacity:0;letter-spacing:.8em;transform:scale(.6)}to{opacity:1;letter-spacing:.12em;transform:none}}
 @keyframes tfUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
 .tf{position:fixed;inset:0;z-index:9999;display:grid;place-content:center;justify-items:center;gap:10px;text-align:center;color:#fff;overflow:hidden;background:radial-gradient(circle at 50% 45%,var(--b),#02040a 75%);animation:tfIn .5s both}
 .tf:before{content:"";position:absolute;left:50%;top:42%;width:170vmax;height:170vmax;background:repeating-conic-gradient(var(--c) 0 6deg,transparent 6deg 20deg);opacity:.16;transform:translate(-50%,-50%);animation:tfSpin 40s linear infinite;-webkit-mask:radial-gradient(circle,#000 5%,transparent 55%);mask:radial-gradient(circle,#000 5%,transparent 55%)}
 .tf>*{position:relative}.tf-t{animation:tfRise 1.6s cubic-bezier(.2,.9,.3,1) .3s both,tfGlow 2.6s ease-in-out 1.9s infinite}
 .tf h1{font-size:clamp(26px,6vw,54px);font-weight:900;color:var(--c);text-shadow:0 0 30px var(--c);animation:tfTxt 1s ease 1.6s both;margin:0}
 .tf p{margin:0;animation:tfUp .6s ease 2.2s both;font-size:18px}.tf .b{animation:tfUp .6s ease 2.6s both;margin-top:10px;padding:13px 34px;border:0;border-radius:99px;font-weight:900;font-size:16px;cursor:pointer;color:#111;background:linear-gradient(135deg,#fff3a8,#f5c518)}
  @keyframes tfBurst{0%{transform:translate(0,0) scale(1);opacity:1}100%{transform:translate(var(--x),var(--y)) scale(.2);opacity:0}}
 @keyframes tfTw{0%,100%{opacity:0;transform:scale(.3) rotate(0)}50%{opacity:1;transform:scale(1.2) rotate(90deg)}}
 @keyframes tfBeam{0%,100%{opacity:.15}50%{opacity:.45}}
 .tf-f{position:absolute;width:6px;height:6px;border-radius:50%;animation:tfBurst 1.4s ease-out forwards;box-shadow:0 0 8px currentColor}
 .tf-s{position:absolute;font-size:26px;color:var(--c);text-shadow:0 0 12px var(--c);animation:tfTw 1.8s ease-in-out infinite}
 .tf-l{position:absolute;top:-10%;width:22vw;height:120%;background:linear-gradient(180deg,var(--c),transparent 75%);opacity:.2;filter:blur(24px);animation:tfBeam 3s ease-in-out infinite}
 .tf-c{position:absolute;top:-20px;width:10px;height:16px;animation:tfFall linear forwards}`;document.head.appendChild(s)}
 const L=t==='liga',d=document.createElement('div');d.className='tf';d.style.setProperty('--c',L?'#f5c518':'#93c5fd');d.style.setProperty('--b',L?'#0f3d22':'#14284f');
 d.innerHTML=`<div class="tf-t">${trofeuSVG(t,Math.min(260,innerWidth*.55))}</div><h1>${L?'CAMPEÃO BRASILEIRO':'CAMPEÃO DA COPA DO BRASIL'} ${r.ano}!</h1><p>${crest(r.sigla,34)}<br><b>${esc(r.clube)}</b> conquistou o título sob o seu comando</p><button class="b">CONTINUAR</button>`;
 const cs=L?['#f5c518','#22c55e','#fff','#fde68a']:['#93c5fd','#fff','#3b82f6','#e2e8f0'];
 for(let i=0;i<90;i++){const c=document.createElement('i');c.className='tf-c';c.style.left=Math.random()*100+'%';c.style.background=cs[i%cs.length];c.style.animationDuration=(2.5+Math.random()*3)+'s';c.style.animationDelay=(1.2+Math.random()*3)+'s';d.appendChild(c)}
 for(const x of [8,70])d.insertAdjacentHTML('afterbegin',`<i class="tf-l" style="left:${x}vw;transform:rotate(${x<50?-14:14}deg);animation-delay:${x/40}s"></i>`);
 for(let i=0;i<14;i++)d.insertAdjacentHTML('beforeend',`<span class="tf-s" style="left:${18+Math.random()*64}%;top:${12+Math.random()*60}%;animation-delay:${1.5+Math.random()*2.5}s;font-size:${14+Math.random()*22}px">✦</span>`);
 const fw=setInterval(()=>{if(!d.isConnected)return clearInterval(fw);const cx=15+Math.random()*70,cy=15+Math.random()*45,col=cs[Math.floor(Math.random()*cs.length)];
  for(let i=0;i<26;i++){const a=i/26*6.283,v=60+Math.random()*90,f=document.createElement('i');f.className='tf-f';f.style.cssText=`left:${cx}%;top:${cy}%;color:${col};background:${col};--x:${Math.cos(a)*v}px;--y:${Math.sin(a)*v}px`;d.appendChild(f);setTimeout(()=>f.remove(),1500)}},650);
 d.querySelector('.b').onclick=()=>{d.remove();ok()};document.body.appendChild(d)})}
async function checarTrofeus(c){if(!c||!c.temporada_id||window.__tf)return;window.__tf=1;
 for(const t of ['liga','copa']){try{const r=await api('tecnico/titulo.php',{method:'POST',body:{tipo:t}});if(r.novo)await trofeu(t,r)}catch(e){}}}

/* PÊNALTIS DO MATA-MATA */
async function checarPenaltis(){if($('#pn'))return;let p;try{p=(await api('copa/penaltis.php')).pendente}catch(e){return}if(!p||$('#pn'))return;
 document.head.insertAdjacentHTML('beforeend',`<style>
 #pn{width:100vw;height:100vh;max-width:100vw;max-height:100vh;margin:0;border:0;padding:16px;overflow:auto;color:#fff;text-align:center;background:radial-gradient(circle at 50% 30%,#14532d,#02040a 75%)}
 #pn h2{margin:6px 0;font-style:italic;color:#facc15}.pn-pl{display:flex;justify-content:center;align-items:center;gap:14px;flex-wrap:wrap}
 .pn-dots i{display:inline-block;width:14px;height:14px;border-radius:50%;margin:2px;background:#ffffff30}.pn-dots i.g{background:#22c55e}.pn-dots i.x{background:#ef4444}
 .pn-campo{position:relative;width:min(92vw,520px);height:270px;margin:12px auto}
 .pn-trave{position:absolute;inset:0 0 80px;border:8px solid #fff;border-bottom:0;background:repeating-linear-gradient(90deg,#fff2 0 1px,transparent 1px 18px),repeating-linear-gradient(#fff2 0 1px,transparent 1px 18px)}
 .pn-gk,.pn-bola{position:absolute;left:50%;transform:translateX(-50%);transition:all .55s cubic-bezier(.2,.8,.3,1);line-height:1}
 .pn-gk{top:92px;font-size:74px}.pn-bola{top:220px;font-size:38px}
 .pn-msg{font-size:30px;font-weight:900;min-height:42px}
 .pn-bt{display:flex;justify-content:center;gap:10px;margin-top:8px}.pn-bt button{min-width:96px}</style>`);
 const d=document.createElement('dialog');d.id='pn';d.oncancel=e=>e.preventDefault();
 d.innerHTML=`<h2>PÊNALTIS · ${esc(p.fase)}</h2><div class="pn-pl">${crest(p.eu.sigla,40)}<b>${esc(p.eu.nome)}</b><b>${p.placar} x ${p.placar}</b><b>${esc(p.adv.nome)}</b>${crest(p.adv.sigla,40)}</div>
 <p class="pn-dots">Você: <span id="pn-a"></span><br>Adversário: <span id="pn-b"></span></p><b id="pn-vez"></b>
 <div class="pn-campo"><div class="pn-trave"></div><div class="pn-gk">🧤</div><div class="pn-bola">⚽</div></div><div class="pn-msg" id="pn-msg"></div>
 <div class="pn-bt"><button class="btn y" data-l="E">⬅ Esquerda</button><button class="btn y" data-l="M">⬆ Meio</button><button class="btn y" data-l="D">Direita ➡</button></div>`;
 document.body.appendChild(d);d.showModal();
 const X={E:'18%',M:'50%',D:'82%'},gk=$('.pn-gk',d),bola=$('.pn-bola',d),bts=$$('.pn-bt button',d);
 const marca=(v)=>[0,...Array(Math.max(5,v.length)-1)].map((_,i)=>`<i class="${v[i]===1?'g':v[i]===0?'x':''}"></i>`).join('');
 const placar=s=>{$('#pn-a').innerHTML=marca(s.eu_c);$('#pn-b').innerHTML=marca(s.adv_c);$('#pn-vez').textContent=s.eu_c.length===s.adv_c.length?'Sua cobrança: escolha onde chutar':'Cobrança deles: escolha onde pular'};
 let est={eu_c:p.eu_c||[],adv_c:p.adv_c||[]};placar(est);
 bts.forEach(b=>b.onclick=async()=>{bts.forEach(x=>x.disabled=true);let r;
  try{r=await api('copa/penaltis.php',{method:'POST',body:{lado:b.dataset.l}})}catch(e){alert(e.message);bts.forEach(x=>x.disabled=false);return}
  gk.style.left=X[r.goleiro];bola.style.left=X[r.chute];bola.style.top=r.gol?'45px':r.chute===r.goleiro?'120px':'-20px';
  setTimeout(()=>{$('#pn-msg').textContent=r.gol?(r.minha_vez?'GOOOL!':'Gol deles'):r.chute===r.goleiro?(r.minha_vez?'DEFENDEU o goleiro!':'VOCÊ DEFENDEU!'):'PRA FORA!';
   est={eu_c:r.eu_c,adv_c:r.adv_c};placar(est)},550);
  setTimeout(()=>{if(r.fim){$('#pn-msg').textContent=r.venceu?'🏆 CLASSIFICADO!':'❌ Eliminado';$('#pn-vez').textContent='';
     $('.pn-bt',d).innerHTML='<button class="btn y">Continuar</button>';$('.pn-bt button',d).onclick=()=>location.reload();return}
   $('#pn-msg').textContent='';gk.style.left=bola.style.left='50%';bola.style.top='220px';bts.forEach(x=>x.disabled=false)},2100)})}

/* avisos (bolinha vermelha) no menu: Diretoria (mensagens não lidas e metas concluídas) e Técnico (ofertas de clubes) */
const avKey=()=>'ng_av'+(window.EQUIPE?EQUIPE.id:0);
function zerarAviso(k){try{const c=JSON.parse(sessionStorage.getItem(avKey()));if(c){c[k]=0;sessionStorage.setItem(avKey(),JSON.stringify(c))}}catch(e){}}
async function atualizarAvisos(forcar){
  if(!$('.nav'))return;
  const agora=Date.now();let c=null;forcar=forcar||/\/(diretoria|tecnico)\.php/.test(location.pathname);
  try{c=JSON.parse(sessionStorage.getItem(avKey()))}catch(e){}
  if(forcar||!c||agora-c.t>15000){
    const q=async f=>{try{return await f()}catch(e){return 0}};
    const[d,t]=await Promise.all([
      q(async()=>{const e=await api('diretoria/acao.php',{method:'POST',body:{acao:'estado'}});return e.nao_lidas||0}),
      q(async()=>(await api('tecnico/dados.php')).ofertas.length)]);
    c={t:agora,d,tc:t};try{sessionStorage.setItem(avKey(),JSON.stringify(c))}catch(e){}
  }
  let tot=0;
  [['diretoria.php',c.d],['tecnico.php',c.tc]].forEach(([h,n])=>{const a=$('.nav a[href="'+h+'"]');if(!a)return;const o=a.querySelector('.nvb');if(o)o.remove();
    if(n>0){tot+=n;a.insertAdjacentHTML('beforeend','<span class="nvb" title="'+n+' novidade'+(n>1?'s':'')+'">'+(n>99?'99+':n)+'</span>')}});
  document.title=(tot?'('+tot+') ':'')+document.title.replace(/^\(\d+\) /,'');
}
