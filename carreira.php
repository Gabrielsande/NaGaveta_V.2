<?php require __DIR__.'/inc/layout.php'; topo('Carreira','carreira.php'); ?>
<div id="novo" class="card hide"><h3>Nova carreira</h3><p class="mut">Escolha o clube que você vai comandar.</p>
 <label>Nome do save</label><input id="save" value="Minha carreira" maxlength="100" style="max-width:300px">
 <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));margin-top:14px" id="cb"></div></div>

<div id="jogo" class="hide">
 <div class="banner" id="bn">
  <div id="bcrest"></div>
  <div><span class="mut" id="eq"></span><h2 id="eqn"></h2></div>
  <div class="stats">
   <div class="stat"><small>Força do XI</small><b class="hl" id="ov">—</b></div>
   <div class="stat"><small>Escalados</small><b id="qt">—</b></div>
   <div class="stat"><small>Saldo</small><b id="sd">—</b></div>
   <div class="stat"><small>Forma</small><b id="fb">—</b></div>
   <div class="stat"><small>Química</small><b id="qm">—</b></div>
  </div>
 </div>

 <div class="grid g3">
  <div class="card">
   <div class="row sp"><h3>Escalação</h3>
    <div class="row" style="gap:8px;flex-wrap:wrap">
     <div class="dd" id="es"><button type="button" class="dd-b" id="es-b"></button><div class="dd-l hide" id="es-l"></div></div>
     <select id="fm" style="width:130px"></select>
    </div></div>
   <p class="mut" id="es-info" style="font-size:12px;margin:8px 0 10px"></p>
   <div class="campo"><i class="mk mid"></i><i class="mk circ"></i><i class="mk ga"></i><i class="mk gb"></i><i class="mk pa"></i><i class="mk pb"></i><div id="pl"></div></div>
   <div class="row" style="justify-content:space-between;margin-top:12px;flex-wrap:wrap">
    <span class="mut" style="font-size:12px">Arraste os jogadores com o mouse entre o campo, o banco e os não relacionados. Clique para mudar o número da camisa.</span>
    <div class="row"><span class="msg" id="sm" style="color:var(--g2)"></span><button class="btn o" id="rs">Resetar time</button><button class="btn y" id="sv">Salvar escalação</button></div>
   </div>
  </div>

  <div class="col">
   <div class="card"><h3>Camisa do time</h3><p class="mut" style="margin:2px 0 12px">Personalize o uniforme. Vale para todos os jogadores.</p>
    <div class="kit"><div class="pv" id="kpv"></div>
     <div class="f">
      <div><label>Cor principal</label><input type="color" id="kp"></div>
      <div><label>Cor secundária</label><input type="color" id="ks"></div>
      <div><label>Cor do número</label><input type="color" id="kn"></div>
      <div style="grid-column:1/-1"><label>Padrão</label><select id="kpad"><option value="liso">Lisa</option><option value="listras">Listras verticais</option><option value="aros">Listras horizontais</option><option value="faixa">Faixa</option><option value="metades">Metades</option></select></div>
      <div style="grid-column:1/-1"><button class="btn o s" id="kreset">Restaurar cores do clube</button></div>
     </div></div></div>
   <div class="card"><div class="row sp"><h3>Banco de reservas <small class="mut">· vão pro jogo</small></h3><span class="mut" id="bq"></span></div><div class="bench" id="bench" style="margin-top:10px"></div><div class="row sp" style="margin-top:16px"><h3>Não relacionados <small class="mut">· ficam fora do jogo</small></h3><span class="mut" id="nq"></span></div><div class="bench" id="fora" style="margin-top:10px"></div><button class="btn y" id="el-abrir" style="margin-top:12px;width:100%">👥 Elenco</button><button class="btn y" id="cl-abrir" style="margin-top:8px;width:100%">🏆 Classificação</button></div>
  </div>
 </div>

 <dialog id="eldlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:980px;width:96%">
  <div class="row sp" style="flex-wrap:wrap;gap:10px"><div><h3>Elenco</h3><span class="mut">Edite o número da camisa, renove, venda ou empreste</span></div><div class="row"><input id="q" placeholder="Buscar jogador..." style="width:200px"><button class="btn d s" onclick="eldlg.close()">Fechar</button></div></div>
  <div class="flt" id="el-fl"></div>
  <div class="scroll" style="max-height:52vh;margin-top:8px"><table><thead><tr><th>Camisa</th><th>Nome</th><th>Posição</th><th class="n">Força</th><th>Contrato</th><th class="n">Nº</th><th>Mercado</th></tr></thead><tbody id="el"></tbody></table></div>
  <div class="card" id="el-ac" style="display:none;margin-top:10px"></div>
  <p class="msg" id="el-m"></p>
  <div id="el-emp" style="margin-top:6px"></div>
 </dialog>

 <dialog id="cldlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:760px;width:96%">
  <div class="row sp" style="flex-wrap:wrap;gap:10px"><div><h3>Classificação</h3><span class="mut" id="cl-sub">Brasileirão</span></div><button class="btn d s" onclick="cldlg.close()">Fechar</button></div>
  <div class="tabs" id="cl-tabs" style="margin:12px 0 10px"><button type="button" class="tab on" data-t="tab">Classificação</button><button type="button" class="tab" data-t="art">⚽ Artilheiros</button><button type="button" class="tab" data-t="ass">🎯 Assistentes</button></div>
  <div class="scroll" style="max-height:58vh"><div id="cl-body"></div></div>
 </dialog>

 <div class="card" style="margin-top:16px">
 <div class="row sp" style="flex-wrap:wrap;gap:10px"><h3>Calendário</h3>
  <div class="row"><button class="btn d s" id="ag-p">◀</button><b id="ag-t" style="min-width:140px;text-align:center"></b><button class="btn d s" id="ag-n">▶</button><button class="btn d s" id="ag-h">Próximo jogo</button></div>
  <button class="btn y s" id="ag-novo">🤝 Marcar amistoso · R$ 300</button></div>
 <div class="cal" id="ag-g"></div>
 <div class="cal-leg"><span>⚽ <i style="color:#22c55e">Brasileirão</i></span><span>🏆 <i style="color:#f59e0b">Copa do Brasil</i></span><span>🤝 <i style="color:#38bdf8">Amistoso</i></span></div>
</div>
<dialog id="adlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:380px;width:92%"><h3>Marcar amistoso</h3>
 <p class="mut" style="margin:6px 0">Custa R$ 300,00, cobrado só se o outro clube aceitar.</p>
 <label>Adversário</label><select id="ag-f"></select>
 <label>Mando de campo</label><select id="ag-mando"><option value="CASA">Em casa</option><option value="FORA">Fora de casa</option></select>
 <label>Data e hora</label><input id="ag-d" type="datetime-local">
 <p class="msg" id="ag-m"></p>
 <div class="row"><button class="btn y s" id="ag-s">Enviar convite</button><button class="btn d s" onclick="adlg.close()">Fechar</button></div></dialog>
<dialog id="adet" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:400px;width:92%"><div id="ad-c"></div>
 <div class="row" style="margin-top:12px"><span id="ad-a"></span><button class="btn d s" onclick="adet.close()">Fechar</button></div></dialog>
 <div class="grid" style="grid-template-columns:1.2fr 1fr;margin-top:16px">
  <div class="card"><h3>Classificação</h3><table><thead><tr><th>#</th><th>Time</th><th class="n">Pts</th><th class="n">SG</th></tr></thead><tbody id="cl"></tbody></table><br><a class="btn y s" href="classificacao.php">Ver tabela</a></div>
  <div class="card"><h3>Próxima rodada</h3><div id="rd" class="mut" style="margin:10px 0">—</div><a class="btn" href="partidas.php">Ver partidas</a></div>
 </div>
</div>

<dialog id="dlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:380px;width:92%"><h3 id="dt"></h3><div id="dl"></div><br><button class="btn d s" onclick="dlg.close()">Fechar</button></dialog>

<style>
/* seletor de estilo (mesmo visual do seletor de formação) */
.dd{position:relative;width:200px}
.dd-b{width:100%;text-align:left;background:#1b2436;border:1px solid var(--bd);border-radius:8px;color:var(--tx);padding:10px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font:inherit}
.dd-b::after{content:'\25BE';opacity:.7;margin-left:8px}
.dd-l{position:absolute;right:0;top:calc(100% + 4px);min-width:100%;z-index:30;background:#1b2436;border:1px solid var(--bd);border-radius:8px;overflow:hidden;box-shadow:0 8px 24px #000a}
.dd-l div{padding:9px 10px;cursor:pointer;white-space:nowrap}
.dd-l div:hover{background:#27324a}.dd-l div.on{color:var(--y)}
/* filtros do elenco e abas da classificação */
.flt{display:flex;flex-wrap:wrap;gap:6px;margin:10px 0 2px}
.chip,#cl-tabs .tab{background:#1b2436;border:1px solid var(--bd);color:var(--tx);border-radius:20px;padding:5px 12px;font:inherit;font-size:13px;cursor:pointer}
.chip small{color:var(--mut);margin-left:4px}
.chip.on,#cl-tabs .tab.on{background:var(--y);border-color:var(--y);color:#000;font-weight:700}
.chip.on small{color:#000a}
.z-lib td:first-child{box-shadow:inset 3px 0 0 #60a5fa}.z-reb td:first-child{box-shadow:inset 3px 0 0 var(--r)}
.cl-leg{display:flex;gap:14px;margin-top:10px;font-size:12px;color:var(--mut)}.cl-leg i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:5px;vertical-align:middle}
.es-tip{position:fixed;z-index:60;max-width:270px;background:#0b1220;border:1px solid var(--y);border-radius:10px;padding:10px 12px;font-size:12px;line-height:1.5;box-shadow:0 8px 24px #000a;pointer-events:none}
.es-tip b{color:var(--y);display:block;margin-bottom:4px;font-size:13px}
/* arrastar e soltar */
.jg,.bn{cursor:grab;user-select:none;-webkit-user-select:none}
.drag-ghost{position:fixed!important;z-index:100;pointer-events:none;opacity:.9;transform:translate(-50%,-50%)!important;margin:0;filter:none!important}
.drag-orig{opacity:.3!important}.drag-over{outline:2px dashed var(--y);outline-offset:3px;border-radius:8px}
.jg.improv .ov{background:var(--r);color:#fff}
/* FASE 1 */
.fm{display:inline-flex;gap:3px;margin-left:6px;vertical-align:middle}
.fm i{width:10px;height:10px;border-radius:50%;display:block}
.fV{background:#22c55e}.fE{background:#94a3b8}.fD{background:#ef4444}
.carta{width:190px;margin:0 auto 14px;padding:12px 14px 16px;border-radius:14px 14px 40px 40px;color:#1a1306;text-align:center;box-shadow:0 6px 18px #0008}
.carta.ouro{background:linear-gradient(160deg,#f7e08a,#d4a63a 55%,#a97c1e)}
.carta.prata{background:linear-gradient(160deg,#f1f5f9,#b6c0cc 55%,#8794a3)}
.carta.bronze{background:linear-gradient(160deg,#e8b48a,#b87333 55%,#8a5424)}
.carta .ct{display:flex;align-items:flex-start;justify-content:space-between}
.carta .ct>div{display:flex;flex-direction:column;align-items:flex-start;gap:2px}
.carta .cov{font-size:34px;font-weight:900;line-height:1}
.carta small{font-size:12px;font-weight:800}
.carta .cnm{font-weight:900;text-transform:uppercase;font-size:15px;border-bottom:1px solid #0004;padding-bottom:6px;margin:4px 0 8px}
.carta .st{display:grid;grid-template-columns:1fr 1fr;gap:2px 12px;font-size:13px;text-align:left}
</style>
<div class="es-tip hide" id="es-tip"></div>
<script>
let STIL={},ESTILO='EQUILIBRADO',ELENCO=[],FORM=[],F=null,LINE={},SLOT=null,BANK=[],BANKSET=false,KIT=null,NUM={},UID=0,SIGLA={},CUR=null;
const tipo=s=>s.replace(/\d+/g,''), last=n=>{const p=n.trim().split(/\s+/);return p[p.length-1]};
const POS={GOL:'Goleiro',ZAG:'Zagueiro',LAT:'Lateral',MEI:'Meia',ATA:'Atacante'};

/* uniforme padrão: [principal, secundária, padrão] */
const DEF={NOV:['#f5c400','#111111','liso'],JUV:['#00784a','#ffffff','listras'],VIL:['#d71920','#ffffff','liso'],FOR:['#1c4a9c','#d71920','aros'],CRI:['#f5c400','#111111','listras'],ACG:['#d71920','#111111','listras'],CRB:['#d71920','#ffffff','listras'],GOI:['#006b3f','#ffffff','liso'],SPT:['#c8102e','#111111','aros'],OPE:['#111111','#ffffff','listras'],SBE:['#f5c400','#111111','liso'],BSP:['#d71920','#ffffff','listras'],ATH:['#111111','#ffffff','listras'],CUI:['#f5c400','#00784a','liso'],NAU:['#c8102e','#ffffff','listras'],CEA:['#111111','#ffffff','listras'],AVA:['#1e4fa3','#ffffff','listras'],LON:['#5bb8e8','#ffffff','listras'],AMG:['#00843d','#111111','listras'],PON:['#ffffff','#111111','faixa'],FLA:['#c8102e','#111111','aros'],COR:['#ffffff','#111111','liso'],PAL:['#006437','#ffffff','liso'],SAO:['#ffffff','#e30613','faixa'],SAN:['#ffffff','#111111','liso'],VAS:['#111111','#ffffff','faixa'],FLU:['#7a1631','#00873e','listras'],BOT:['#111111','#ffffff','listras'],GRE:['#0d80bf','#111111','listras'],INT:['#e30613','#ffffff','liso'],CRU:['#1e4fa3','#ffffff','liso'],CAM:['#111111','#ffffff','listras']};
Object.assign(DEF,{CAP:['#c8102e','#111111','listras'],BAH:['#ffffff','#1e4fa3','liso'],RBB:['#ffffff','#e30613','liso'],VIT:['#e30613','#111111','aros'],MIR:['#f2c200','#006437','liso'],CFC:['#ffffff','#00533e','faixa'],REM:['#0b2a5b','#ffffff','liso'],CHA:['#00873e','#ffffff','liso']});

const defKit=s=>{const d=DEF[s]||['#334155','#ffffff','liso'];return{p:d[0],s:d[1],n:ink(d[0]),pad:d[2]}};

function shirt(k,num,w=48){const id='sh'+(++UID),P='M18 4 L8 10 L2 24 L11 28 L14 22 L14 52 L46 52 L46 22 L49 28 L58 24 L52 10 L42 4 Q30 13 18 4Z';let pat='';
 if(k.pad==='listras')pat=[14,26,38].map(x=>`<rect x="${x}" y="0" width="6" height="56" fill="${k.s}"/>`).join('');
 else if(k.pad==='aros')pat=[9,21,33,45].map(y=>`<rect x="0" y="${y}" width="60" height="6" fill="${k.s}"/>`).join('');
 else if(k.pad==='faixa')pat=`<rect x="0" y="24" width="60" height="8" fill="${k.s}"/>`;
 else if(k.pad==='metades')pat=`<rect x="30" y="0" width="30" height="56" fill="${k.s}"/>`;
 const ty=(k.pad==='faixa')?45:(k.pad==='aros'?41:38);
 return `<svg class="shirt" width="${w}" height="${Math.round(w*56/60)}" viewBox="0 0 60 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="60" height="56" fill="${k.p}"/>${pat}<rect x="0" y="0" width="14" height="30" fill="${k.s}" opacity=".0"/><path d="M18 4 Q30 13 42 4 L40 1 Q30 8 20 1Z" fill="${k.s}"/></g><path d="${P}" fill="none" stroke="#000" stroke-opacity=".55" stroke-width="1.6"/>${num!=null?`<text x="30" y="${ty}" text-anchor="middle" font-size="19" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${k.n}" stroke="${ink(k.n)}" stroke-width="2" paint-order="stroke" stroke-linejoin="round">${num}</text>`:''}</svg>`}

const ls=(k,v)=>{try{if(v===undefined)return JSON.parse(localStorage.getItem(k));localStorage.setItem(k,JSON.stringify(v))}catch(e){return null}};
const kitKey=()=>'ng_kit_'+C.equipe_id, numKey=()=>'ng_num_'+C.equipe_id;

/* números: sugestão padrão por posição */
const PREF={GOL:[1,12,22],LAT:[2,6,16,17],ZAG:[3,4,13,14,15],MEI:[5,8,10,7,18,20,21,23],ATA:[9,11,19,77,99]};
function ensureNums(){const used=new Set(Object.values(NUM));
 for(const j of ELENCO){if(NUM[j.jogador_id])continue;let n=(PREF[j.posicao]||[]).find(x=>!used.has(x));if(!n){n=1;while(used.has(n))n++}NUM[j.jogador_id]=n;used.add(n)}
 ls(numKey(),NUM)}
function dups(){const c={};Object.values(NUM).forEach(n=>c[n]=(c[n]||0)+1);return new Set(Object.keys(c).filter(n=>c[n]>1).map(Number))}
function setNum(id,v){v=parseInt(v);if(!(v>=1&&v<=99))return false;NUM[id]=v;ls(numKey(),NUM);pitch();bench();marcarDup();return true}
function marcarDup(){const d=dups();$$('#el input.num').forEach(i=>i.classList.toggle('dup',d.has(+i.value)))}

function coords(sl){const o={},row=(a,y)=>a.forEach((s,i)=>o[s]=[(i+1)/(a.length+1)*100,y]),of=t=>sl.filter(s=>tipo(s)===t);
 row(of('GOL'),88);const lat=of('LAT'),zag=of('ZAG');row(lat.length?[lat[0],...zag,lat[1]].filter(Boolean):zag,70);
 const m=of('MEI');if(m.length>4){row(m.slice(0,2),54);row(m.slice(2),36)}else row(m,46);row(of('ATA'),14);return o}
function autoFill(force){if(force)LINE={};const ids=new Set(ELENCO.map(j=>j.jogador_id));
 for(const s in LINE)if(!ids.has(LINE[s]))delete LINE[s];
 const used=new Set(Object.values(LINE));
 for(const s of F.slots){if(LINE[s])continue;const j=ELENCO.filter(j=>j.posicao===tipo(s)&&!used.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];if(j){LINE[s]=j.jogador_id;used.add(j.jogador_id)}}if(force)BANKSET=false;if(!BANKSET)autoBank()}
const byId=id=>ELENCO.find(x=>x.jogador_id===id);
const forcaEm=(j,s)=>j.posicao===tipo(s)?j.forca:j.forca-(j.posicao==='GOL'||tipo(s)==='GOL'?30:10);

function pitch(){const c=coords(F.slots);
 $('#pl').innerHTML=F.slots.map(s=>{const j=byId(LINE[s]);const [x,y]=c[s];
  return `<div class="jg${j&&j.posicao!==tipo(s)?' improv':''}" data-s="${s}" style="left:${x}%;top:${y}%">${j?`<span class="ov">${forcaEm(j,s)}</span>${shirt(KIT,NUM[j.jogador_id],50)}<b class="nm">${esc(last(j.jogador))}</b>`:`<div class="vz">+</div><b class="nm">${tipo(s)}</b>`}</div>`}).join('');
 const ps=F.slots.filter(s=>byId(LINE[s])).map(s=>forcaEm(byId(LINE[s]),s));
 $('#ov').textContent=ps.length?Math.round(ps.reduce((a,v)=>a+v,0)/ps.length):'—';$('#qt').textContent=ps.length+'/'+F.slots.length;
 kitPrev()}
function normBank(){const on=new Set(Object.values(LINE)),ids=new Set(ELENCO.map(j=>j.jogador_id));BANK=[...new Set(BANK)].filter(id=>ids.has(id)&&!on.has(id)).slice(0,9)}
function autoBank(){const on=new Set(Object.values(LINE)),r=ELENCO.filter(j=>!on.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca),g=r.find(j=>j.posicao==='GOL'),o=g?[g]:[];r.forEach(j=>{if(o.length<9&&!o.includes(j))o.push(j)});BANK=o.map(j=>j.jogador_id);BANKSET=true}
function bench(){normBank();const on=new Set(Object.values(LINE)),bk=BANK.map(byId).filter(Boolean),fo=ELENCO.filter(j=>!on.has(j.jogador_id)&&!BANK.includes(j.jogador_id)).sort((a,b)=>b.forca-a.forca);
 const card=(j,f)=>`<div class="bn${f?' fora':''}" data-b="${j.jogador_id}">${shirt(KIT,NUM[j.jogador_id],42)}<b>${esc(last(j.jogador))}</b><small>${j.posicao} · ${j.forca}</small></div>`;
 $('#bq').textContent=bk.length+'/9 no jogo';$('#nq').textContent=fo.length+' fora do jogo';
 $('#bench').innerHTML=bk.map(j=>card(j)).join('')||'<span class="mut">Banco vazio. Toque em um não relacionado para levar ao banco.</span>';
 $('#fora').innerHTML=fo.map(j=>card(j,1)).join('')||'<span class="mut">Todos os reservas vão para o jogo.</span>'}
/* filtros do elenco: posição (de GOL a ATA), para empréstimo e à venda */
let FLT='TODOS';
const FLTS=[['TODOS','Todos'],['GOL','Goleiros'],['ZAG','Zagueiros'],['LAT','Laterais'],['MEI','Meias'],['ATA','Atacantes'],['EMP','Para empréstimo'],['VEN','À venda']];
const POSORD=['GOL','ZAG','LAT','MEI','ATA'];
const fltOk=(j,f)=>{const l=(GS[j.jogador_id]||{}).listagem;return f==='TODOS'||(f==='EMP'?!!l&&l.tipo==='EMPRESTIMO':f==='VEN'?!!l&&l.tipo==='VENDA':j.posicao===f)};
function tabela(){const q=$('#q').value.toLowerCase();
 $('#el-fl').innerHTML=FLTS.map(([k,n])=>`<button type="button" class="chip${k===FLT?' on':''}" data-fl="${k}">${n}<small>${ELENCO.filter(j=>fltOk(j,k)).length}</small></button>`).join('');
 const L=ELENCO.filter(j=>fltOk(j,FLT)&&j.jogador.toLowerCase().includes(q)).sort((a,b)=>POSORD.indexOf(a.posicao)-POSORD.indexOf(b.posicao)||b.forca-a.forca||a.jogador.localeCompare(b.jogador));
 $('#el').innerHTML=L.map(j=>{const g=GS[j.jogador_id]||{},l=g.listagem,np=l?l.propostas.length:0;
  const mk=l?`<span class="hl">📢 ${l.tipo==='VENDA'?'À venda':'Para empréstimo'}</span> <button class="btn y s" data-a="p" data-id="${j.jogador_id}">Propostas (${np})</button> <button class="btn d s" data-a="x" data-id="${j.jogador_id}">Retirar</button>`
   :`<button class="btn d s" data-a="r" data-id="${j.jogador_id}">Renovar</button> <button class="btn d s" data-a="v" data-id="${j.jogador_id}">Vender</button> <button class="btn d s" data-a="e" data-id="${j.jogador_id}">Emprestar</button> <button class="btn d s" data-id="${j.jogador_id}">Remover</button>`;
  return `<tr><td>${shirt(KIT,NUM[j.jogador_id],34)}</td><td>${esc(j.jogador)}</td><td>${POS[j.posicao]||j.posicao}</td><td class="n hl">${j.forca}</td><td>${g.contrato_ano||'-'}${g.vence?' <small class="mut">(vence)</small>':''}</td><td class="n"><input class="num" type="number" min="1" max="99" data-n="${j.jogador_id}" value="${NUM[j.jogador_id]}"></td><td><div class="row" style="flex-wrap:wrap;gap:6px">${mk}</div></td></tr>`}).join('')||`<tr><td colspan=7 class="mut">${ELENCO.length?'Nenhum jogador neste filtro.':'Elenco vazio. Contrate no Mercado.'}</td></tr>`;marcarDup()}
$('#el-fl').onclick=e=>{const b=e.target.closest('[data-fl]');if(!b)return;FLT=b.dataset.fl;tabela()};
function kitPrev(){$('#kpv').innerHTML=shirt(KIT,10,86)+crest(SG,34)}
const pc=v=>{const n=Math.round((v-1)*100);return(n>0?'+':'')+n+'%'};
const esB=$('#es-b'),esL=$('#es-l'),esTip=$('#es-tip');let esT=null,esHov=null;
function tipHide(){clearTimeout(esT);esTip.classList.add('hide')}
/* depois de 5s com o mouse parado no item, mostra como o estilo funciona */
function tipArm(el,k,lado){tipHide();esT=setTimeout(()=>{const e=STIL[k];if(!e)return;
 esTip.innerHTML='<b>'+esc(e.nome)+'</b>'+esc(e.descricao)+'<br><span class="mut">Ataque '+pc(e.ataque)+' · Defesa '+pc(e.defesa)+'</span>';
 esTip.classList.remove('hide');const r=el.getBoundingClientRect(),w=esTip.offsetWidth,h=esTip.offsetHeight;
 let x=lado?r.left-w-8:r.right-w,y=lado?r.top:r.bottom+6;
 if(x<8)x=Math.min(r.right+8,innerWidth-w-8);if(y+h>innerHeight-8)y=Math.max(8,innerHeight-h-8);
 esTip.style.left=Math.max(8,x)+'px';esTip.style.top=y+'px'},5000)}
function estiloUI(){if(!F)return;const e=STIL[ESTILO]||{nome:ESTILO,ataque:1,defesa:1};
 esB.innerHTML='<span>'+esc(e.nome)+'</span>';
 esL.innerHTML=Object.entries(STIL).map(([k,v])=>`<div data-e="${k}" class="${k===ESTILO?'on':''}">${esc(v.nome)}</div>`).join('');
 $('#es-info').textContent='Efeito com a formação '+F.nome+': ataque '+pc((F.mod_ataque||1)*e.ataque)+' · defesa '+pc((F.mod_defesa||1)*e.defesa)+'. Salve a escalação para valer nas partidas. Deixe o mouse 5s sobre um estilo para ver como ele funciona.'}
esB.onclick=()=>{tipHide();esL.classList.toggle('hide')};
esB.onmouseenter=()=>{if(esL.classList.contains('hide'))tipArm(esB,ESTILO,false)};esB.onmouseleave=tipHide;
esL.onmouseover=ev=>{const t=ev.target.closest('[data-e]');if(t&&t!==esHov){esHov=t;tipArm(t,t.dataset.e,true)}};
esL.onmouseleave=()=>{esHov=null;tipHide()};
esL.onclick=ev=>{const t=ev.target.closest('[data-e]');if(!t)return;ESTILO=t.dataset.e;esL.classList.add('hide');esHov=null;tipHide();estiloUI()};
document.addEventListener('click',ev=>{if(!$('#es').contains(ev.target))esL.classList.add('hide')});
function refreshAll(){pitch();bench();tabela();estiloUI()}

/* ---------- arrastar jogadores com o mouse ---------- */
let DRAG=null,ARRASTOU=false;
function mover(id,alvo){
 const s=Object.keys(LINE).find(k=>LINE[k]===id),i=BANK.indexOf(id),A=s?['s',s]:i>=0?['b',i]:['f'];
 const t=alvo.dataset.s,tid=+alvo.dataset.b||0;let B,outro;
 if(t){B=['s',t];outro=LINE[t]}
 else if(tid){const j=BANK.indexOf(tid);B=j>=0?['b',j]:['f'];outro=tid}
 else if(alvo.id==='bench'){if(A[0]==='b')return;if(BANK.length>=9)return alert('O banco está cheio (9/9). Solte em cima de um reserva para trocar.');B=['b',BANK.length]}
 else B=['f'];
 if(outro===id)return;
 const por=([tp,k],v)=>{if(tp==='s'){if(v)LINE[k]=v;else delete LINE[k]}else if(tp==='b')BANK[k]=v};
 por(B,id);por(A,outro);
 BANK=BANK.filter(Boolean);BANKSET=true;refreshAll();$('#sm').textContent='Salve a escalação para valer.'}
const alvoEm=e=>{const el=document.elementFromPoint(e.clientX,e.clientY);return el&&el.closest('.jg,.bn,#bench,#fora')};
const limpa=()=>$$('.drag-over').forEach(x=>x.classList.remove('drag-over'));
document.addEventListener('pointerdown',e=>{if(e.pointerType==='touch'||e.button!==0)return;
 const el=e.target.closest('#pl .jg,#bench .bn,#fora .bn');if(!el)return;
 const id=el.dataset.s?LINE[el.dataset.s]:+el.dataset.b;if(!id)return;
 e.preventDefault();DRAG={el,id,x:e.clientX,y:e.clientY,g:null}});
document.addEventListener('pointermove',e=>{if(!DRAG)return;
 if(!DRAG.g){if(Math.hypot(e.clientX-DRAG.x,e.clientY-DRAG.y)<6)return;
  const g=DRAG.el.cloneNode(true);g.classList.add('drag-ghost');g.style.width=DRAG.el.offsetWidth+'px';
  DRAG.el.parentNode.appendChild(g);DRAG.g=g;DRAG.el.classList.add('drag-orig')}
 DRAG.g.style.left=e.clientX+'px';DRAG.g.style.top=e.clientY+'px';limpa();
 const a=alvoEm(e);if(a&&a!==DRAG.el)a.classList.add('drag-over')});
function solta(e){const d=DRAG;DRAG=null;if(!d||!d.g)return;
 d.g.remove();d.el.classList.remove('drag-orig');limpa();
 ARRASTOU=true;setTimeout(()=>ARRASTOU=false,0);
 const a=e.type==='pointerup'&&alvoEm(e);if(a&&a!==d.el)mover(d.id,a)}
document.addEventListener('pointerup',solta);document.addEventListener('pointercancel',solta);
/* o clique que vem depois de um arraste não abre o diálogo */
document.addEventListener('click',e=>{if(ARRASTOU){e.stopPropagation();e.preventDefault()}},true);

/* editor de camisa */
function kitLoad(){$('#kp').value=KIT.p;$('#ks').value=KIT.s;$('#kn').value=KIT.n;$('#kpad').value=KIT.pad}
function kitSet(){KIT={p:$('#kp').value,s:$('#ks').value,n:$('#kn').value,pad:$('#kpad').value};ls(kitKey(),KIT);refreshAll()}
['kp','ks','kn'].forEach(i=>$('#'+i).oninput=kitSet);$('#kpad').onchange=kitSet;
$('#kreset').onclick=()=>{KIT=defKit(SG);ls(kitKey(),KIT);kitLoad();refreshAll()};

/* diálogo: trocar jogador + número */
function dlgBody(){const jid=CUR,j=byId(jid);if(!j)return;
 let h=`<div class="row" style="margin:8px 0 14px"><div id="dp">${shirt(KIT,NUM[jid],64)}</div><div><b>${esc(j.jogador)}</b><br><span class="mut">${POS[j.posicao]||j.posicao} · força ${j.forca}</span><label style="margin-top:6px">Nº da camisa</label><input class="num" id="dn" type="number" min="1" max="99" value="${NUM[jid]}"></div></div>`;
 if(SLOT){h+=`<label>Trocar jogador (${tipo(SLOT)})</label>`+listaPos(tipo(SLOT))}
 else{h+=BANK.includes(jid)?'<button class="btn d" data-bk="out" style="width:100%;margin-top:12px">🚫 Tirar do jogo (Não relacionados)</button>':BANK.length<9?'<button class="btn y" data-bk="in" style="width:100%;margin-top:12px">✅ Levar para o banco (vai pro jogo)</button>':'<p class="mut" style="margin-top:12px">Banco cheio (9/9). Tire alguém do banco para levar este jogador.</p>'}
 $('#dl').innerHTML=h}
function listaPos(t){return ELENCO.filter(j=>j.posicao===t).map(j=>`<button class="btn d s opt" data-j="${j.jogador_id}">${shirt(KIT,NUM[j.jogador_id],30)}<span>${esc(j.jogador)}</span><span class="f2">${j.forca}</span></button>`).join('')||'<p class="mut">Nenhum jogador nessa posição.</p>'}
$('#pl').onclick=e=>{const el=e.target.closest('.jg');if(!el)return;SLOT=el.dataset.s;CUR=LINE[SLOT]||null;
 if(CUR){$('#dt').textContent='Editar jogador'}else{$('#dt').textContent='Escolher '+(POS[tipo(SLOT)]||tipo(SLOT))}
 if(CUR)dlgBody();else $('#dl').innerHTML=listaPos(tipo(SLOT));dlg.showModal()};
$('#fora').onclick=$('#bench').onclick=e=>{const el=e.target.closest('.bn');if(!el)return;SLOT=null;CUR=+el.dataset.b;$('#dt').textContent='Camisa do jogador';dlgBody();dlg.showModal()};
$('#dl').onclick=e=>{const k=e.target.closest('[data-bk]');if(k){if(k.dataset.bk==='in'){if(BANK.length<9&&!BANK.includes(CUR))BANK.push(CUR)}else BANK=BANK.filter(x=>x!==CUR);BANKSET=true;dlg.close();refreshAll();return}
 const b=e.target.closest('[data-j]');if(!b)return;const id=+b.dataset.j;
 const prev=LINE[SLOT],wasB=BANK.includes(id),o=Object.keys(LINE).find(k=>LINE[k]===id);if(o)LINE[o]=LINE[SLOT];LINE[SLOT]=id;if(o&&!LINE[o])delete LINE[o];
 if(wasB){BANK=BANK.filter(x=>x!==id);if(prev&&!o&&BANK.length<9)BANK.push(prev)}dlg.close();refreshAll()};
$('#dl').oninput=e=>{if(e.target.id!=='dn')return;if(setNum(CUR,e.target.value)){$('#dp').innerHTML=shirt(KIT,NUM[CUR],64);tabela()}};
$('#el').oninput=e=>{const id=e.target.dataset.n;if(id)setNum(+id,e.target.value)};

$('#fm').onchange=()=>{F=FORM.find(f=>f.id==$('#fm').value);autoFill(true);refreshAll()};
$('#rs').onclick=()=>{autoFill(true);refreshAll()};
$('#sv').onclick=async()=>{const js=F.slots.map(s=>({posicao_campo:s,jogador_id:LINE[s],numero_camisa:NUM[LINE[s]]}));
 if(js.some(j=>!j.jogador_id))return alert('Preencha todas as posições antes de salvar.');
 const ns=js.map(j=>j.numero_camisa);if(new Set(ns).size!==ns.length)return alert('Há números de camisa repetidos na escalação.');
 try{await api('escalacao/salvar.php',{method:'POST',body:{equipe_id:C.equipe_id,formacao_id:F.id,estilo:ESTILO,jogadores:js,banco:(normBank(),BANK)}});$('#sm').textContent='Escalação salva!';setTimeout(()=>$('#sm').textContent='',2500)}catch(x){alert(x.message)}};
$('#q').oninput=tabela;
$('#el').onclick=async e=>{const b=e.target.closest('button[data-id]');if(!b)return;const id=b.dataset.id;
 if(b.dataset.a)return egAcao(b.dataset.a,id);
 if(!confirm('Remover jogador do elenco?'))return;
 try{await api('elenco/dispensar.php',{method:'POST',body:{equipe_id:C.equipe_id,jogador_id:+id}});ELENCO=ELENCO.filter(j=>j.jogador_id!=id);autoFill();refreshAll();await header()}catch(x){alert(x.message)}};

 /* ELENCO (gestão): contrato, mercado (venda/empréstimo com propostas) */
let GS={},EG=null;
async function gsLoad(){try{EG=await api('elenco/gestao.php',{query:{equipe_id:C.equipe_id}});GS={};EG.jogadores.forEach(j=>GS[j.jogador_id]=j);
 $('#el-emp').innerHTML=EG.emprestados.length?'<b>Emprestados</b>'+EG.emprestados.map(x=>`<div class="row sp" style="margin-top:6px"><span>${POS[x.posicao]||x.posicao} · ${esc(x.jogador)} (${x.forca}) <small class="mut">→ ${esc(x.clube_destino)}, volta no fim da temporada</small></span><button class="btn d s" data-ret="${x.jogador_id}">Chamar de volta</button></div>`).join(''):'';
 tabela()}catch(e){}}
async function egSync(msg){ELENCO=(await api('elenco/listar.php',{query:{equipe_id:C.equipe_id}})).jogadores;autoFill();refreshAll();await header();$('#el-ac').style.display='none';await gsLoad();$('#el-m').textContent=msg||''}
async function egPost(url,body,okMsg){try{const r=await api(url,{method:'POST',body:{equipe_id:C.equipe_id,...body}});await egSync(r.mensagem||okMsg)}catch(x){$('#el-m').textContent=x.message}}
function egAcao(a,id){const j=ELENCO.find(x=>x.jogador_id==id),g=GS[id],box=$('#el-ac');if(!j||!g)return;$('#el-m').textContent='';
 if(a==='v'||a==='e')return egPost('elenco/listar_mercado.php',{jogador_id:+id,tipo:a==='v'?'VENDA':'EMPRESTIMO'});
 if(a==='x')return egPost('elenco/listar_mercado.php',{jogador_id:+id,tipo:''});
 box.style.display='';
 if(a==='r'){box.innerHTML=`<b>Renovar ${esc(j.jogador)}</b><div class="row" style="margin-top:8px;flex-wrap:wrap"><select id="el-n">${[1,2,3].map(n=>`<option value="${n}">+${n} temporada${n>1?'s':''} · ${brl(g.custo_renovacao_ano*n)}</option>`).join('')}</select><button class="btn y s" id="el-ok">Confirmar</button><button class="btn d s" id="el-no">Cancelar</button></div>`;
  $('#el-ok').onclick=()=>egPost('elenco/renovar.php',{jogador_id:+id,temporadas:+$('#el-n').value});$('#el-no').onclick=()=>box.style.display='none'}
 if(a==='p'){const l=g.listagem;box.innerHTML=`<b>Propostas por ${esc(j.jogador)}</b> <small class="mut">(${l.tipo==='VENDA'?'venda':'empréstimo até o fim da temporada'})</small>`+
   (l.propostas.length?l.propostas.map(p=>`<div class="row sp" style="margin-top:8px"><span><b>${esc(p.clube)}</b> oferece <span class="hl">${brl(p.valor)}</span></span><span class="row"><button class="btn y s" data-pp="${p.id}" data-ac="ACEITAR">Aceitar</button><button class="btn d s" data-pp="${p.id}" data-ac="RECUSAR">Recusar</button></span></div>`).join(''):'<p class="mut" style="margin-top:6px">Ainda sem propostas. Novas chegam a cada rodada jogada.</p>')+'<div style="margin-top:8px"><button class="btn d s" id="el-no">Fechar</button></div>';
  $('#el-no').onclick=()=>box.style.display='none'}}
$('#el-ac').onclick=e=>{const b=e.target.closest('[data-pp]');if(b)egPost('elenco/proposta.php',{proposta_id:+b.dataset.pp,acao:b.dataset.ac})};
$('#el-emp').onclick=e=>{const b=e.target.closest('[data-ret]');if(b)egPost('elenco/retornar.php',{jogador_id:+b.dataset.ret})};

$('#el-abrir').onclick=async()=>{FLT='TODOS';$('#el-m').textContent='';$('#el-ac').style.display='none';await gsLoad();tabela();eldlg.showModal()};

 /* CLASSIFICAÇÃO + ARTILHEIROS + ASSISTENTES (Brasileirão da temporada) */
let CLD={rank:[],art:null,ass:null},CLT='tab';
function clDraw(){const body=$('#cl-body');$$('#cl-tabs [data-t]').forEach(b=>b.classList.toggle('on',b.dataset.t===CLT));
 if(CLT==='tab'){const R=CLD.rank,n=R.length;
  body.innerHTML=R.length?`<table style="font-size:13px"><thead><tr><th>#</th><th>Time</th><th class="n">P</th><th class="n">J</th><th class="n">V</th><th class="n">E</th><th class="n">D</th><th class="n">GP</th><th class="n">GC</th><th class="n">SG</th></tr></thead><tbody>`+
   R.map(t=>`<tr class="${t.clube_id===C.clube_id?'me ':''}${t.posicao<=4?'z-lib':t.posicao>n-4?'z-reb':''}"><td>${t.posicao}</td><td><span class="cell">${crest(t.sigla||'',20)}${esc(t.clube)}<span class="fm">${fmDots(t.clube_id)}</span></span></td><td class="n hl">${t.pontos}</td><td class="n">${t.jogos}</td><td class="n">${t.vitorias}</td><td class="n">${t.empates}</td><td class="n">${t.derrotas}</td><td class="n">${t.gols_pro}</td><td class="n">${t.gols_contra}</td><td class="n">${t.saldo_gols}</td></tr>`).join('')+
   `</tbody></table><div class="cl-leg"><span><i style="background:#60a5fa"></i>G4</span><span><i style="background:var(--r)"></i>Z3</span></div>`:'<p class="mut">Não foi possível carregar a classificação.</p>';return}
 const L=CLT==='art'?CLD.art:CLD.ass,col=CLT==='art'?'Gols':'Assist.';
 if(L===null)return body.innerHTML='<p class="mut">Não foi possível carregar as estatísticas.</p>';
 if(!L.length)return body.innerHTML='<p class="mut">Ainda não há '+(CLT==='art'?'gols':'assistências')+' registrados nesta temporada. Eles aparecem conforme as partidas forem jogadas.</p>';
 body.innerHTML=`<table><thead><tr><th>#</th><th>Jogador</th><th>Time</th><th class="n">${col}</th></tr></thead><tbody>`+
  L.map(x=>`<tr class="${x.clube_id===C.clube_id?'me':''}"><td>${x.colocacao}</td><td>${esc(x.jogador)} <small class="mut">${x.posicao}</small></td><td><span class="cell">${crest(x.sigla||'',20)}${esc(x.clube)}</span></td><td class="n hl">${x.total}</td></tr>`).join('')+'</tbody></table>'}
$('#cl-tabs').onclick=e=>{const b=e.target.closest('[data-t]');if(!b)return;CLT=b.dataset.t;clDraw()};
$('#cl-abrir').onclick=async()=>{CLT='tab';$('#cl-sub').textContent='Brasileirão · Temporada '+(C.numero||1)+' · '+C.ano;$('#cl-body').innerHTML='<p class="mut">Carregando...</p>';cldlg.showModal();
 const [r,e]=await Promise.all([api('ranking.php',{query:{temporada_id:C.temporada_id}}).catch(()=>null),api('estatisticas.php',{query:{temporada_id:C.temporada_id}}).catch(()=>null)]);
 CLD={rank:r?r.ranking:[],art:e?e.artilheiros:null,ass:e?e.assistentes:null};clDraw()};

 /* AGENDA = calendário do meu time (Brasileirão + Copa + amistosos) */
let AG=[],AINFO={},CM=new Date(),CL=[],AD=new Date();
const p2=n=>String(n).padStart(2,'0'),ymd=d=>`${d.getFullYear()}-${p2(d.getMonth()+1)}-${p2(d.getDate())}`;
const COR={LIGA:'#22c55e',COPA:'#f59e0b',AMISTOSO:'#38bdf8'},ICO={LIGA:'⚽',COPA:'🏆',AMISTOSO:'🤝'};
const MESES=['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
const proxJogo=()=>AG.find(j=>j.status!=='FINALIZADA'&&j.tipo!=='AMISTOSO')||AG.find(j=>j.status!=='FINALIZADA');
function agChip(j){const eu=j.clube_casa_id===C.clube_id,adv=eu?j.sigla_fora:j.sigla_casa,fim=j.status==='FINALIZADA';
 let cls='';if(fim){const g=eu?j.gols_casa-j.gols_fora:j.gols_fora-j.gols_casa;cls=g>0?' v':g<0?' d':' e'}
 return `<button class="cal-j${cls}" style="border-color:${COR[j.tipo]}" data-j="${j.id}">${ICO[j.tipo]} ${eu?'vs':'@'} ${esc(adv)}${fim?' '+j.gols_casa+'x'+j.gols_fora:''}</button>`}
function agDraw(){const y=CM.getFullYear(),m=CM.getMonth(),ini=new Date(y,m,1-new Date(y,m,1).getDay()),pj=proxJogo(),pd=pj?pj.data_hora.slice(0,10):'';
 $('#ag-t').textContent=MESES[m]+' '+y;
 const por={};AG.forEach(j=>{const d=j.data_hora.slice(0,10);(por[d]=por[d]||[]).push(j)});
 let h=['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'].map(d=>`<div class="cal-h">${d}</div>`).join('');
 for(let i=0;i<42;i++){const d=new Date(ini);d.setDate(ini.getDate()+i);const k=ymd(d);
  h+=`<div class="cal-d${d.getMonth()!==m?' fora':''}${k===pd?' prox':''}"><span class="cal-n">${d.getDate()}</span>${(por[k]||[]).map(agChip).join('')}</div>`}
 $('#ag-g').innerHTML=h}
async function agLoad(){const r=await api('agenda/calendario.php',{query:{temporada_id:C.temporada_id}});AG=r.jogos;AINFO=r.amistoso;agDraw()}
async function agInit(){await agLoad();const n=proxJogo();if(n)CM=new Date(n.data_hora.replace(' ','T'));CM.setDate(1);
 CL=(await api('clubes/listar.php')).clubes.filter(c=>c.id!==C.clube_id);$('#ag-f').innerHTML=CL.map(c=>`<option value="${c.id}">${esc(c.nome)}</option>`).join('');agDraw()}
const agMes=d=>{CM=new Date(CM.getFullYear(),CM.getMonth()+d,1);agDraw()};
$('#ag-p').onclick=()=>agMes(-1);$('#ag-n').onclick=()=>agMes(1);
$('#ag-h').onclick=()=>{const n=proxJogo();CM=n?new Date(n.data_hora.replace(' ','T')):new Date();CM.setDate(1);agDraw()};
$('#ag-novo').onclick=()=>{$('#ag-m').textContent='';const mn=AINFO.min,mx=AINFO.max;
 if(!mn){alert('Não há datas disponíveis para amistoso.');return}
 const d=new Date(mn+'T20:00');d.setDate(d.getDate()+2);if(ymd(d)>mx)d.setTime(new Date(mx+'T20:00').getTime());
 const di=$('#ag-d');di.min=mn+'T00:00';di.max=mx+'T23:59';di.value=ymd(d)+'T20:00';adlg.showModal()};
$('#ag-s').onclick=async()=>{const body={temporada_id:C.temporada_id,adversario_id:+$('#ag-f').value,mando:$('#ag-mando').value,data_hora:$('#ag-d').value},m=$('#ag-m');
 m.textContent='Enviando convite...';
 try{const r=await api('agenda/amistoso.php',{method:'POST',body});m.textContent=r.mensagem;
  if(r.aceito){await agLoad();await header();setTimeout(()=>adlg.close(),1400)}}catch(x){m.textContent=x.message}};
$('#ag-g').onclick=e=>{const b=e.target.closest('[data-j]');if(!b)return;const j=AG.find(x=>x.id==b.dataset.j);if(!j)return;
 const fim=j.status==='FINALIZADA',dt=j.data_hora,quando=dt.slice(8,10)+'/'+dt.slice(5,7)+'/'+dt.slice(0,4)+' às '+dt.slice(11,16);
 $('#ad-c').innerHTML=`<h3>${esc(j.rotulo)}</h3><p class="mut">${quando}${j.local_partida?' · '+esc(j.local_partida):''}</p>
  <div class="row sp" style="margin-top:10px"><span class="cell">${crest(j.sigla_casa,34)}<b>${esc(j.clube_casa)}</b></span><b class="hl">${fim?j.gols_casa+' x '+j.gols_fora:'x'}</b><span class="cell"><b>${esc(j.clube_fora)}</b>${crest(j.sigla_fora,34)}</span></div>
  <p class="mut" style="margin-top:10px">${fim?'Partida encerrada.':'Partida agendada.'}</p>`;
 let a='';
 if(!fim){
  if(j.tipo==='AMISTOSO'){const antes=AG.some(o=>o.tipo!=='AMISTOSO'&&o.status!=='FINALIZADA'&&o.data_hora<j.data_hora);
   a=antes?'<span class="mut">Disponível depois dos jogos anteriores.</span>':`<a class="btn y s" href="ao_vivo.php?partida=${j.id}">▶ Jogar amistoso</a>`}
  else a='<a class="btn y s" href="partidas.php">Ir para Partidas</a>'}
 $('#ad-a').innerHTML=a;adet.showModal()};

/* ===== FASE 1: forma, carta, química ===== */
let FORMA={},NOTAS={};
const fmTxt={V:'Vitória',E:'Empate',D:'Derrota'};
function fmCalc(P){const f={};
 P.filter(p=>p.status==='FINALIZADA'&&p.gols_casa!=null&&p.gols_fora!=null).sort((a,b)=>a.rodada-b.rodada||a.data_hora.localeCompare(b.data_hora)).forEach(p=>{
  [[p.clube_casa_id,p.gols_casa,p.gols_fora],[p.clube_fora_id,p.gols_fora,p.gols_casa]].forEach(([id,g,s])=>{(f[id]=f[id]||[]).push(g>s?'V':g===s?'E':'D')})});
 for(const id in f)f[id]=f[id].slice(-5);return f}
const fmDots=id=>(FORMA[id]||[]).map(r=>`<i class="f${r}" title="${fmTxt[r]}"></i>`).join('');
function fmInit(partidas){FORMA=fmCalc(partidas);
 $('#fb').innerHTML=fmDots(C.clube_id)?`<span class="fm" style="margin:0">${fmDots(C.clube_id)}</span>`:'—';
 $$('[data-f]').forEach(e=>e.innerHTML=fmDots(+e.dataset.f));quim();
 api('jogadores/listar.php').then(d=>d.jogadores.forEach(x=>NOTAS[x.id]=x)).catch(()=>{})}

/* química do XI: entrosamento por clube de origem + posição certa − números repetidos */
function quim(){const el=$('#qm');if(!el||!F)return;
 const xi=F.slots.map(s=>({s,j:byId(LINE[s])})),cl={},ns={};
 xi.forEach(({j})=>{if(!j)return;cl[j.sigla_clube]=(cl[j.sigla_clube]||0)+1;const n=NUM[j.jogador_id];ns[n]=(ns[n]||0)+1});
 let t=0;xi.forEach(({s,j})=>{if(!j)return;t+=j.posicao!==tipo(s)?.2:.4+.2*Math.min(3,cl[j.sigla_clube]-1)});
 const ent=Math.round(t/F.slots.length*100),rep=Object.values(ns).reduce((a,v)=>a+(v>1?v-1:0),0),q=Math.max(0,ent-rep*10);
 el.textContent=q;el.style.color=q>=80?'var(--g2)':q>=50?'var(--y)':'var(--r)';
 el.parentElement.title=`Entrosamento ${ent}% · números repetidos: ${rep}`}
const _pitch=pitch;pitch=function(){_pitch();quim()};

/* carta do jogador (aparece no topo do diálogo) */
function carta(j){const N=NOTAS[j.jogador_id]||{},tier=j.forca>=85?'ouro':j.forca>=75?'prata':'bronze',
 st=[['ATA',N.nota_ataque],['PAS',N.nota_passe],['DEF',N.nota_defesa],['GOL',N.nota_goleiro]].filter(x=>x[1]>0);
 return `<div class="carta ${tier}"><div class="ct"><div><b class="cov">${j.forca}</b><small>${j.posicao}</small>${crest(j.sigla_clube||'',26)}</div><span id="cs">${shirt(KIT,NUM[j.jogador_id],78)}</span></div><div class="cnm">${esc(j.jogador)}</div><div class="st">${st.map(([k,v])=>`<span><b>${v}</b> ${k}</span>`).join('')}</div></div>`}
const _dlgBody=dlgBody;dlgBody=function(){_dlgBody();const j=byId(CUR);if(j)$('#dl').insertAdjacentHTML('afterbegin',carta(j))};
$('#dl').addEventListener('input',e=>{if(e.target.id==='dn'&&$('#cs'))$('#cs').innerHTML=shirt(KIT,NUM[CUR],78)});

async function novo(forcar){$('#novo').classList.remove('hide');
 if(forcar)$('#novo').insertAdjacentHTML('beforeend','<a class="btn d s" href="modos.php" style="margin-top:12px;display:inline-block">← Cancelar e voltar</a>');
 let T=null;if(!forcar)try{T=(await api('carreira/trocar_clube.php')).troca}catch(e){}
 if(T)$('#novo').insertAdjacentHTML('afterbegin',`<div class="card" style="margin-bottom:14px"><h3>Você deixou o ${esc(T.clube)}</h3><p class="mut">A temporada ${T.ano} continua de onde você parou. Escolha o seu novo clube.</p></div>`);
 const d=await api('clubes/listar.php',{query:T?{}:{base:1}});
 $('#cb').innerHTML=['A','B'].map(v=>`<h4 style="grid-column:1/-1;margin:10px 0 0">Série ${v}</h4>`+d.clubes.filter(c=>c.divisao===v&&(!T||c.id!==T.clube_id&&v===T.divisao)).map(c=>`<button class="btn d" data-c="${c.id}" style="display:flex;align-items:center;gap:10px;text-align:left">${crest(c.sigla,30)}<span>${esc(c.nome)}</span></button>`).join('')).join('');
 $('#cb').onclick=async e=>{const b=e.target.closest('[data-c]');if(!b)return;try{await api(T?'carreira/trocar_clube.php':'carreira/criar.php',{method:'POST',body:{clube_id:+b.dataset.c,nome_save:$('#save').value,novo_jogo:!!forcar}});location.href='carreira.php'}catch(x){alert(x.message)}}}

(async()=>{await header();if(new URLSearchParams(location.search).get('novo')==='1')return novo(true);let c;try{c=(await api('carreira/atual.php')).carreira}catch(e){if(e.status===404)return novo();return $('#main-msg').textContent=e.message}
 window.C=c;SG=c.sigla||'';$('#jogo').classList.remove('hide');
 const [c1,c2]=cores(SG);$('#bn').style.setProperty('--c1',c1==='#ffffff'?'#475569':c1);$('#bn').style.setProperty('--c2',c2);
 $('#bcrest').innerHTML=crest(SG,64);$('#eqn').textContent=c.clube||c.equipe;$('#eq').textContent=c.nome_save+' · Temporada '+(c.numero||1);$('#sd').textContent=brl(c.saldo);
 KIT=ls(kitKey())||defKit(SG);NUM=ls(numKey())||{};kitLoad();
 const [e,f,cl]=await Promise.all([api('elenco/listar.php',{query:{equipe_id:c.equipe_id}}),api('escalacao/obter.php',{query:{equipe_id:c.equipe_id}}),api('clubes/listar.php')]);
 cl.clubes.forEach(x=>SIGLA[x.id]=x.sigla);
 ELENCO=e.jogadores;FORM=f.formacoes;STIL=f.estilos||{};$('#fm').innerHTML=FORM.map(x=>`<option value="${x.id}">${x.nome}</option>`).join('');
 if(f.escalacao){ESTILO=f.escalacao.estilo||'EQUILIBRADO';F=FORM.find(x=>x.id===f.escalacao.formacao_id)||FORM[0];f.escalacao.jogadores.forEach(j=>{LINE[j.posicao_campo]=j.jogador_id;if(+j.numero_camisa>0)NUM[j.jogador_id]=+j.numero_camisa});if((f.escalacao.banco||[]).length){BANK=f.escalacao.banco.map(Number);BANKSET=true}}else F=FORM[0];
 ensureNums();$('#fm').value=F.id;autoFill();refreshAll();gsLoad();
 const r=await api('ranking.php',{query:{temporada_id:c.temporada_id}});
 $('#cl').innerHTML=r.ranking.slice(0,8).map(t=>`<tr class="${t.clube_id===c.clube_id?'me':''}"><td>${t.posicao}</td><td><span class="cell">${crest(t.sigla||'',20)}${esc(t.clube)}<span class="fm" data-f="${t.clube_id}"></span></span></td><td class="n hl">${t.pontos}</td><td class="n">${t.saldo_gols}</td></tr>`).join('');
 const a=await api('agenda/listar.php',{query:{temporada_id:c.temporada_id}});
  agInit();
 fmInit(a.partidas);
 const n=a.partidas.find(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===c.clube_id||p.clube_fora_id===c.clube_id));
 $('#rd').innerHTML=n?`<div class="row sp" style="margin-bottom:8px"><span class="cell">${crest(SIGLA[n.clube_casa_id]||'',34)}<b>${esc(n.clube_casa)}</b></span><span class="mut">x</span><span class="cell"><b>${esc(n.clube_fora)}</b>${crest(SIGLA[n.clube_fora_id]||'',34)}</span></div>Rodada ${n.rodada} · ${esc(n.data_hora)}`:`<div class="row sp"><b>Temporada ${c.ano} encerrada</b><button class="btn y" id="nt">Iniciar temporada ${c.ano+1}</button></div>`;
 // o Brasileirão acabou, mas a final da Copa é depois: não deixa encerrar a temporada antes dela
 if(!n){let cp=null;try{cp=await api('copa/listar.php',{query:{temporada_id:c.temporada_id}})}catch(e){}
  const vivo=cp&&(cp.proxima||cp.confrontos.some(x=>x.status!=='FINALIZADO'&&(x.clube_casa_id===c.clube_id||x.clube_fora_id===c.clube_id)));
  if(vivo)$('#rd').innerHTML=`<div class="row sp"><b>Falta a Copa do Brasil${cp.proxima?': '+esc(cp.proxima.fase_nome)+' em '+cp.proxima.data_hora.slice(0,10).split('-').reverse().join('/'):''}</b><a class="btn y" href="partidas.php">Ir para Partidas</a></div>`;
  agLoad()}
 const bt=$('#nt');if(bt)bt.onclick=async()=>{if(!confirm('Encerrar a temporada ${c.ano}? As partidas que faltarem serão simuladas.'))return;bt.disabled=true;try{await api('carreira/nova_temporada.php',{method:'POST',body:{}});location.reload()}catch(x){alert(x.message);bt.disabled=false}}})();
</script>
<?php rodape();