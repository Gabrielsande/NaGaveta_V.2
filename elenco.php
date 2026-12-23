<?php require __DIR__.'/inc/layout.php'; topo('Elenco','elenco.php'); ?>
<style>
.ele{max-width:1100px;margin:0 auto}.ele .flt{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0}
.ele table{width:100%}.ele td,.ele th{white-space:nowrap}
.ovr{display:inline-block;min-width:34px;padding:3px 6px;border-radius:8px;background:var(--y);color:#111;font-weight:900;text-align:center}
.eh{--c1:#334155;--c2:#fff;position:relative;overflow:hidden;border-radius:18px;border:1px solid #ffffff1f;border-bottom:4px solid var(--c2);padding:20px;margin-bottom:14px;background:linear-gradient(105deg,var(--c1),#111827 62%)}
.eh:after{content:attr(data-sg);position:absolute;right:-8px;bottom:-34px;font-size:150px;font-weight:900;color:#ffffff0d;pointer-events:none}
.eh-top{display:flex;gap:18px;align-items:center;flex-wrap:wrap;position:relative;z-index:1}.eh h1{margin:0}
.ring{--v:0;margin-left:auto;width:104px;height:104px;border-radius:50%;display:grid;place-items:center;background:conic-gradient(#22ff22 calc(var(--v)*1%),#ffffff1a 0)}
.ring div{width:86px;height:86px;border-radius:50%;background:#0b1220;display:grid;place-content:center;text-align:center}.ring b{font-size:32px;line-height:1}
.eh-st{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px;margin-top:16px;position:relative;z-index:1}
.eh-st div,.eh-sec{background:#0b1220cc;border:1px solid #ffffff1f;border-radius:12px;padding:10px;text-align:center}.eh-st small{display:block;color:var(--mut)}.eh-st b{font-size:22px}
.eh-sec{display:grid;gap:6px;margin-top:10px;text-align:left;position:relative;z-index:1}.eh-l{display:grid;grid-template-columns:70px 1fr 30px;gap:8px;align-items:center}
.eh-l i{display:block;height:8px;border-radius:9px;background:#ffffff1a}.eh-l u{display:block;height:100%;border-radius:9px;background:var(--y)}
.dot{display:inline-block;width:12px;height:12px;border-radius:50%;margin:0 2px}
.al{color:#f87171}.of{color:#4ade80}
</style>
<div class="ele">
 <section class="eh" id="eh"></section>
 <span class="mut" id="res"></span>
 <div class="flt" id="fl"></div>
 <p class="msg" id="m"></p>
 <div class="card" id="ac" style="display:none;margin-bottom:10px"></div>
 <div class="card" style="overflow-x:auto"><table>
  <thead><tr><th>Nome</th><th>Posição</th><th class="n">Overall</th><th class="n">Idade</th><th>País</th><th>Situação</th><th>Ações</th></tr></thead>
  <tbody id="tb"></tbody></table></div>
 <div class="card" id="emp" style="display:none;margin-top:10px"></div>
</div>
<script>
(async()=>{
const P={GOL:'Goleiro',ZAG:'Zagueiro',LAT:'Lateral',MEI:'Meia',ATA:'Atacante'};
await header();
const C=await carreira();if(!C)return;
let UID=0,NUM={},KIT=null;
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

const PREF={GOL:[1,12,22],LAT:[2,6,16,17],ZAG:[3,4,13,14,15],MEI:[5,8,10,7,18,20,21,23],ATA:[9,11,19,77,99]};
let D,F='TODOS';
const ISO={brasil:'br',argentina:'ar',uruguai:'uy',paraguai:'py',chile:'cl',colombia:'co',peru:'pe',equador:'ec',venezuela:'ve',bolivia:'bo',mexico:'mx','estados unidos':'us',canada:'ca','costa rica':'cr',panama:'pa',portugal:'pt',espanha:'es',franca:'fr',italia:'it',alemanha:'de',inglaterra:'gb-eng',holanda:'nl',belgica:'be',suica:'ch',croacia:'hr',servia:'rs',polonia:'pl',dinamarca:'dk',suecia:'se',noruega:'no',turquia:'tr',japao:'jp','coreia do sul':'kr',china:'cn',australia:'au',angola:'ao',nigeria:'ng',gana:'gh',senegal:'sn',camaroes:'cm','costa do marfim':'ci',marrocos:'ma','cabo verde':'cv'};
const bandeira=p=>{const c=ISO[String(p||'').trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'')];
 return (c?`<img src="https://flagcdn.com/${c}.svg" width="24" height="16" alt="" style="object-fit:cover;border-radius:2px;vertical-align:middle;margin-right:6px">`:'')+esc(p)};
const btn=(a,id,t,c='d')=>`<button class="btn ${c} s" data-a="${a}" data-id="${id}">${t}</button>`;
function draw(){
 const J=D.jogadores,n=J.length;
 $('#res').textContent=n?`${n} jogadores · overall médio ${Math.round(J.reduce((s,j)=>s+j.forca,0)/n)} · ${J.filter(j=>j.vence).length} com contrato vencendo`:'Nenhum jogador no elenco.';
 $('#fl').innerHTML=['TODOS',...Object.keys(P)].map(k=>`<button class="btn ${F===k?'y':'d'} s" data-f="${k}">${P[k]||'Todos'}</button>`).join('');
 $('#tb').innerHTML=J.filter(j=>F==='TODOS'||j.posicao===F).map(j=>{
  const l=j.listagem,q=l?l.propostas.length:0,id=j.jogador_id;
  return `<tr><td><span style="display:inline-flex;align-items:center;gap:8px">${KIT?shirt(KIT,NUM[id],32):''}<b>${esc(j.jogador)}</b></span></td><td>${P[j.posicao]}</td><td class="n"><span class="ovr">${j.forca}</span></td><td class="n">${j.idade}</td><td>${bandeira(j.pais)}</td>
  <td>Contrato até ${j.contrato_ano}${j.vence?' <b class="al">· renovar</b>':''}${l?`<br><small>${l.tipo==='VENDA'?'À venda':'Para empréstimo'} · ${q?`<b class="of">${q} oferta(s)</b>`:'sem ofertas'}</small>`:''}</td>
  <td>${btn('r',id,'Renovar',j.vence?'y':'d')} ${l?(q?btn('p',id,'Ver ofertas','y')+' ':'')+btn('x',id,'Tirar do mercado'):btn('v',id,'Vender')+' '+btn('e',id,'Emprestar')}</td></tr>`}).join('');
 $('#emp').style.display=D.emprestados.length?'':'none';
 $('#emp').innerHTML='<h3>Emprestados</h3>'+D.emprestados.map(x=>`<div class="row sp" style="margin-top:8px"><span>${esc(x.jogador)} (${x.forca}) → ${esc(x.clube_destino)}</span>${btn('c',x.jogador_id,'Chamar de volta')}</div>`).join('');
}
const q={equipe_id:C.equipe_id};
const media=a=>a.length?Math.round(a.reduce((s,j)=>s+j.forca,0)/a.length):0;
const ls=k=>{try{return JSON.parse(localStorage.getItem(k))||{}}catch(e){return{}}};
async function topoElenco(){
 const [e,f,a]=await Promise.all([api('elenco/listar.php',{query:q}),api('escalacao/obter.php',{query:q}),api('agenda/listar.php',{query:{temporada_id:C.temporada_id}}).catch(()=>({partidas:[]}))]);
 const E=e.jogadores.map(j=>({...j,jogador_id:+j.jogador_id,forca:+j.forca}));
 const sv=f.escalacao,F=f.formacoes.find(x=>sv&&x.id===sv.formacao_id)||f.formacoes[0],L={},N=ls('ng_num_'+C.equipe_id),used=new Set(),tp=s=>s.replace(/\d+/g,'');
 (sv?sv.jogadores:[]).forEach(x=>{const j=E.find(p=>p.jogador_id===x.jogador_id);if(j&&F.slots.includes(x.posicao_campo)){L[x.posicao_campo]=j;used.add(j.jogador_id);if(+x.numero_camisa>0)N[j.jogador_id]=+x.numero_camisa}});
 F.slots.forEach(s=>{if(L[s])return;const j=E.filter(p=>p.posicao===tp(s)&&!used.has(p.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];if(j){L[s]=j;used.add(j.jogador_id)}});
 KIT=ls('ng_kit_'+C.equipe_id).p?ls('ng_kit_'+C.equipe_id):defKit(C.sigla);
 const usados=new Set(Object.values(N));
 E.forEach(j=>{if(N[j.jogador_id])return;let n=(PREF[j.posicao]||[]).find(x=>!usados.has(x));if(!n){n=1;while(usados.has(n))n++}N[j.jogador_id]=n;usados.add(n)});NUM=N;
 const xi=Object.values(L),cl={},ns={};xi.forEach(j=>{cl[j.sigla_clube]=(cl[j.sigla_clube]||0)+1;if(N[j.jogador_id])ns[N[j.jogador_id]]=(ns[N[j.jogador_id]]||0)+1});
 let t=0;for(const s in L){const j=L[s];t+=j.posicao!==tp(s)?.2:.4+.2*Math.min(3,cl[j.sigla_clube]-1)}
 const quim=Math.max(0,Math.round(t/F.slots.length*100)-Object.values(ns).reduce((s,v)=>s+v-1,0)*10);
 const cor={V:'#22c55e',E:'#94a3b8',D:'#ef4444'};
 const forma=a.partidas.filter(p=>p.status==='FINALIZADA'&&p.gols_casa!=null&&(p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id)).sort((x,y)=>x.rodada-y.rodada||x.data_hora.localeCompare(y.data_hora)).slice(-5)
  .map(p=>{const d=(p.gols_casa-p.gols_fora)*(p.clube_casa_id===C.clube_id?1:-1),r=d>0?'V':d<0?'D':'E';return `<i class="dot" title="${r}" style="background:${cor[r]}"></i>`}).join('')||'—';
 const craque=[...E].sort((a,b)=>b.forca-a.forca)[0],J=D.jogadores,ovr=media(xi);
 const [c1,c2]=cores(C.sigla),h=$('#eh');h.style.setProperty('--c1',c1==='#ffffff'?'#475569':c1);h.style.setProperty('--c2',c2);h.dataset.sg=C.sigla||'';
 const card=(t,v)=>`<div><small>${t}</small><b>${v}</b></div>`;
 h.innerHTML=`<div class="eh-top">${crest(C.sigla,76)}<div><span class="mut">${esc(C.nome_save)} · Temporada ${C.numero||1}</span><h1>${esc(C.clube)}</h1>${craque?`<span>⭐ Craque: <b>${esc(craque.jogador)}</b> (${craque.forca})</span>`:''}</div>
  <div class="ring" style="--v:${ovr}" title="Overall do time titular"><div><b>${ovr||'—'}</b><small>overall</small></div></div></div>
  <div class="eh-st">${card('Jogadores',J.length)}${card('Escalados',xi.length+'/'+F.slots.length)}${card('Química',quim)}${card('Forma',forma)}${card('Idade média',J.length?Math.round(J.reduce((s,j)=>s+j.idade,0)/J.length):'—')}${card('Saldo',brl(D.saldo))}</div>
  <div class="eh-sec">${[['Goleiros',['GOL']],['Defesa',['ZAG','LAT']],['Meio',['MEI']],['Ataque',['ATA']]].map(([n,p])=>{const v=media(E.filter(j=>p.includes(j.posicao)));return `<div class="eh-l"><span>${n}</span><i><u style="width:${v}%"></u></i><b>${v||'—'}</b></div>`}).join('')}</div>`;
}
async function load(){D=await api('elenco/gestao.php',{query:q});draw();await topoElenco().then(draw).catch(e=>$('#m').textContent=e.message)}
async function post(url,body){
 try{const r=await api(url,{method:'POST',body:{equipe_id:C.equipe_id,...body}});$('#ac').style.display='none';await load();await header();$('#m').textContent=r.mensagem||'Feito.'}
 catch(e){$('#m').textContent=e.message}
}
function painel(html){const a=$('#ac');a.innerHTML=html+'<div style="margin-top:8px">'+btn('f',0,'Fechar')+'</div>';a.style.display='';a.scrollIntoView({block:'nearest'})}
$('.ele').onclick=e=>{
 const b=e.target.closest('button');if(!b)return;
 const d=b.dataset,id=+d.id;
 if(d.f){F=d.f;return draw()}
 if(d.pp)return post('elenco/proposta.php',{proposta_id:+d.pp,acao:d.ac});
 if(d.n)return post('elenco/renovar.php',{jogador_id:id,temporadas:+d.n});
 if(d.a==='f')return $('#ac').style.display='none';
 if(d.a==='c')return post('elenco/retornar.php',{jogador_id:id});
 if(d.a==='v'||d.a==='e'||d.a==='x')return post('elenco/listar_mercado.php',{jogador_id:id,tipo:{v:'VENDA',e:'EMPRESTIMO',x:''}[d.a]});
 const j=D.jogadores.find(x=>x.jogador_id===id);if(!j)return;
 if(d.a==='r')painel(`<b>Renovar ${esc(j.jogador)}</b><div class="row" style="margin-top:8px;flex-wrap:wrap">${[1,2,3].map(n=>`<button class="btn y s" data-n="${n}" data-id="${id}">+${n} temporada(s) · ${brl(j.custo_renovacao_ano*n)}</button>`).join('')}</div>`);
 if(d.a==='p')painel(`<b>Ofertas por ${esc(j.jogador)}</b>`+j.listagem.propostas.map(p=>`<div class="row sp" style="margin-top:8px"><span><b>${esc(p.clube)}</b> · ${brl(p.valor)}</span><span class="row"><button class="btn y s" data-pp="${p.id}" data-ac="ACEITAR">Aceitar</button><button class="btn d s" data-pp="${p.id}" data-ac="RECUSAR">Recusar</button></span></div>`).join(''));
};
try{await load()}catch(e){$('#m').textContent=e.message}
})();
</script>
<?php rodape(); ?>
