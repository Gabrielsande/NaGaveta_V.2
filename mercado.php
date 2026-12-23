<?php require __DIR__.'/inc/layout.php'; topo('Mercado','mercado.php'); ?>
<style>
.mx-hero{display:flex;align-items:center;gap:20px;flex-wrap:wrap;padding:20px 24px;border-radius:16px;margin-bottom:16px;border:1px solid var(--bd);background:radial-gradient(900px 220px at 0 -40%,#22ff0030,transparent),linear-gradient(110deg,#0e1a12,#111827 65%)}
.mx-hero h1{font-size:30px;font-weight:900;font-style:italic;letter-spacing:-1px;text-transform:uppercase}.mx-hero h1 span{color:var(--g2)}
.mx-bud{margin-left:auto;min-width:280px;background:#0009;border:1px solid #fff2;border-radius:12px;padding:12px 16px}
.mx-bar{height:10px;border-radius:6px;background:#1b2436;overflow:hidden;display:flex;margin:8px 0}.mx-bar i{display:block;height:100%;transition:width .3s}
.neg{color:var(--r);font-weight:700}
.mx-xr{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:16px}
.mx-xr>div{background:var(--card);border:1px solid var(--bd);border-radius:12px;padding:10px 12px;cursor:pointer;transition:.15s}.mx-xr>div:hover,.mx-xr>div.on{border-color:var(--y)}
.mx-xr b{font-size:20px}.mx-xr small{display:block;color:var(--mut);font-size:11px}.mx-xr .w{color:var(--y)}
.mx-wrap{display:grid;grid-template-columns:230px 1fr 290px;gap:16px;align-items:start}
.mx-f,.mx-b{position:sticky;top:12px}
.mx-pp{display:flex;flex-wrap:wrap;gap:6px}.mx-pp span{padding:4px 10px;border-radius:16px;border:1px solid var(--bd);cursor:pointer;color:var(--mut);font-size:12px}.mx-pp span.on{background:var(--y);color:#000;font-weight:700}
.mx-ck{display:flex;align-items:center;gap:8px;color:var(--tx);font-size:13px}.mx-ck input{width:auto}
input[type=range]{padding:0;height:20px}
.mx-spot{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px}
.mx-spot>div{border:1px dashed #facc1566;background:#facc1510;border-radius:12px;padding:10px 12px;cursor:pointer;display:flex;gap:10px;align-items:center}.mx-spot>div:hover{background:#facc1520}
.mx-spot small{display:block;color:var(--y);font-weight:700;font-size:10px;letter-spacing:.6px;text-transform:uppercase}
.mx-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(168px,1fr));gap:16px}
.cd{position:relative;border-radius:14px 14px 34px 34px;padding:10px 12px 12px;color:#1a1306;cursor:pointer;transition:.15s;box-shadow:0 4px 14px #0007;overflow:hidden}
.cd:hover{transform:translateY(-5px) rotate(-.5deg);box-shadow:0 12px 26px #000b}
.cd.ouro{background:linear-gradient(160deg,#f7e08a,#d4a63a 55%,#a97c1e)}.cd.prata{background:linear-gradient(160deg,#f1f5f9,#b6c0cc 55%,#8794a3)}.cd.bronze{background:linear-gradient(160deg,#e8b48a,#b87333 55%,#8a5424)}
.cd .t{display:flex;justify-content:space-between;align-items:flex-start}.cd .cov{font-size:30px;font-weight:900;line-height:1}.cd small{display:block;font-weight:800;font-size:11px}
.cd .av2{width:64px;height:64px;border-radius:50%;margin:2px auto 6px;display:grid;place-items:center;font-size:24px;font-weight:900;color:#fff;background:radial-gradient(circle at 30% 25%,#0003,#000a);border:2px solid #0004;text-shadow:0 2px 4px #000}
.cd .cnm{font-weight:900;text-transform:uppercase;font-size:13px;text-align:center;border-bottom:1px solid #0004;padding-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cd .st{display:flex;justify-content:space-around;font-size:10px;margin:6px 0;text-align:center}.cd .st b{display:block;font-size:14px}
.cd .ft{display:flex;align-items:center;justify-content:space-between;gap:4px}.cd .pr{font-weight:900;font-size:14px}.cd.caro .pr{color:#b91c1c}
.cd.own{filter:grayscale(.85) brightness(.75)}.cd.sai{opacity:.55}
.cd .gn{position:absolute;left:10px;bottom:46px;font-style:normal;font-size:10px;font-weight:800;background:#16a34a;color:#fff;border-radius:10px;padding:1px 7px}
.rb{position:absolute;top:52px;right:-32px;transform:rotate(38deg);background:#111;color:#fff;font-size:9px;font-style:normal;font-weight:800;padding:2px 34px;letter-spacing:.5px}.rb.g{background:#16a34a}.rb.v{background:#dc2626}
.ib{border:0;border-radius:50%;width:26px;height:26px;cursor:pointer;background:#0003;color:#1a1306;font-weight:900}.ib:hover,.ib.on{background:#111;color:var(--y)}
.cd .sv{border:0;border-radius:8px;padding:5px 9px;font-weight:800;cursor:pointer;background:#111;color:#fff;font-size:11px}
.mx-r{display:grid;grid-template-columns:34px 1fr 48px 140px 56px 80px 64px;gap:10px;align-items:center;padding:8px 6px;border-bottom:1px solid #182134;cursor:pointer}.mx-r:hover{background:#ffffff08}
.mx-li{display:flex;justify-content:space-between;align-items:center;gap:6px;padding:5px 0;border-bottom:1px solid #182134;font-size:13px}.mx-li button{background:none;border:0;color:var(--r);cursor:pointer;font-size:16px}
.mx-b h4{margin:14px 0 4px;font-size:12px;color:var(--mut);text-transform:uppercase;letter-spacing:.5px}
.mx-bk{position:fixed;inset:0;background:#0009;z-index:40}
.mx-dr{position:fixed;top:0;right:0;bottom:0;width:min(430px,100%);background:var(--card);border-left:1px solid var(--bd);transform:translateX(100%);transition:.25s;z-index:50;overflow:auto;padding:20px}.mx-dr.on{transform:none}
.mx-cmp{display:grid;grid-template-columns:70px 1fr 44px;gap:8px;align-items:center;margin:6px 0;font-size:12px}.mx-cmp .bar{height:8px;border-radius:4px;background:#1b2436;overflow:hidden}.mx-cmp .bar i{display:block;height:100%;background:var(--g2)}
.up{color:var(--g2)}.dn{color:var(--r)}
.mx-ts{position:fixed;bottom:20px;left:50%;transform:translateX(-50%);z-index:99;display:flex;flex-direction:column;gap:8px}
.mx-t{background:#0b1220;border:1px solid var(--g2);border-radius:10px;padding:10px 16px;font-weight:600;box-shadow:0 6px 20px #000a}.mx-t.bad{border-color:var(--r)}
@media(max-width:1050px){.mx-wrap{grid-template-columns:1fr}.mx-f,.mx-b{position:static}.mx-xr{grid-template-columns:repeat(3,1fr)}.mx-spot{grid-template-columns:1fr}.mx-r{grid-template-columns:34px 1fr 48px 64px 64px}.mx-r .x{display:none}}
</style>

<div id="mx" class="hide">
 <div class="mx-hero">
  <div><h1>Mercado <span>da Bola</span></h1><span class="mut">Os clubes vendem e emprestam quem não usam, ou quando precisam de caixa · clique num jogador para negociar</span></div>
  <div class="mx-bud" id="bud"></div>
 </div>
 <div class="mx-xr" id="xr"></div>
 <div class="mx-wrap">
  <aside class="mx-f card">
   <h3>Filtros</h3>
   <label>Buscar</label><input id="fq" placeholder="Nome do jogador">
   <label>Posição</label><div class="mx-pp" id="fp"></div>
   <label>Clube</label><select id="fc"></select>
   <label>Força mínima: <b id="fvl"></b></label><input type="range" id="ff">
   <label>Preço máximo: <b id="fpl"></b></label><input type="range" id="fpm" step="0.1">
   <label>Ordenar por</label><select id="fo"><option value="forca">Maior força</option><option value="reforco">Maior reforço pro meu XI</option><option value="pech">Pechincha (reforço por preço)</option><option value="barato">Mais barato</option><option value="caro">Mais caro</option></select>
   <label class="mx-ck" style="margin-top:12px"><input type="checkbox" id="fa"> Só o que cabe no orçamento</label>
   <label class="mx-ck"><input type="checkbox" id="fh" checked> Ocultar quem já é meu</label>
   <div class="row" style="margin-top:12px"><button class="btn d s" id="vc">▦ Cartas</button><button class="btn d s" id="vl">☰ Lista</button></div>
  </aside>
  <section>
   <div class="tabs" id="tb"></div>
   <div class="card hide" id="mf" style="margin-bottom:14px"></div>
   <div class="mx-spot" id="sp"></div>
   <div id="gr"></div>
  </section>
  <aside class="mx-b card">
   <h3>Prancheta</h3><p class="mut" style="margin:2px 0 0;font-size:12px">Entradas e saídas da janela.</p>
   <div id="pr"></div>
   <button class="btn y" id="go" style="width:100%;margin-top:14px">Fechar negócios</button>
  </aside>
 </div>
</div>
<div id="nc" class="card hide">Crie uma carreira para abrir o mercado. <a class="btn y s" href="carreira.php">Ir para Carreira</a></div>
<div class="mx-bk hide" id="bk"></div><div class="mx-dr" id="dr"></div><div class="mx-dr" id="cb" style="width:min(560px,100%)"></div><div class="mx-ts" id="ts"></div>

<script>
const POSQ={GOL:1,ZAG:2,LAT:2,MEI:3,ATA:3},DEPTH={GOL:2,ZAG:4,LAT:4,MEI:5,ATA:4},PN={GOL:'Goleiros',ZAG:'Zagueiros',LAT:'Laterais',MEI:'Meias',ATA:'Atacantes'};
let LST={},CAIXA={},ALL=[],BYID={},MINE=[],MBY={},OWN=new Set(),ENT=new Set(),SAI=new Set(),OBS=new Set(),PMIN=7,PMAX=10,FMIN=70,FMAX=99;
const S={pos:'',q:'',clube:'',pmax:99,fmin:0,pagar:false,ocultar:true,ord:'forca',vis:'cartas',tab:'vitrine',n:60,sit:'',mo:'pos'};
const tier=f=>f>=85?'ouro':f>=80?'prata':'bronze',saldo=()=>+EQUIPE.saldo,c2=v=>Math.round(v*100);
const CR=(s,w)=>typeof crest==='function'?crest(s||'',w):`<b>${esc(s)}</b>`;
const ini=n=>{const p=n.trim().split(/\s+/);return(p.length>1?p[0][0]+p[1][0]:n.slice(0,2)).toUpperCase()};
const stats=j=>[['ATA',j.nota_ataque],['PAS',j.nota_passe],['DEF',j.nota_defesa],['GOL',j.nota_goleiro]].filter(x=>x[1]>0);
const obsKey=()=>'ng_obs_'+EQUIPE.id;
const lsg=()=>{try{return JSON.parse(localStorage.getItem(obsKey()))||[]}catch(e){return[]}},lss=()=>{try{localStorage.setItem(obsKey(),JSON.stringify([...OBS]))}catch(e){}};
function toast(m,bad){const t=document.createElement('div');t.className='mx-t'+(bad?' bad':'');t.textContent=m;$('#ts').appendChild(t);setTimeout(()=>t.remove(),3500)}

/* análise do elenco */
const forcas=pos=>MINE.filter(j=>j.posicao===pos&&!SAI.has(j.jogador_id)).map(j=>j.forca).sort((a,b)=>b-a);
const ganho=j=>Math.max(0,j.forca-(forcas(j.posicao)[POSQ[j.posicao]-1]??45));
const gtxt=j=>{const g=ganho(j);return g>0?`+${(g/11).toFixed(1).replace('.',',')} XI`:''};
const entTot=()=>[...ENT].reduce((a,id)=>a+c2(+BYID[id].preco_base),0),saiTot=()=>[...SAI].reduce((a,id)=>a+c2(+MBY[id].preco_compra),0);
const proj=()=>(c2(saldo())+saiTot()-entTot())/100;

/* lista filtrada */
function base(){if(S.tab==='meu')return MINE.map(m=>({...BYID[m.jogador_id],preco_compra:m.preco_compra})).filter(j=>j.id);
 return S.tab==='radar'?ALL.filter(j=>OBS.has(j.id)):ALL}
function lista(){let L=base().filter(j=>(!S.pos||j.posicao===S.pos)&&(!S.q||j.nome.toLowerCase().includes(S.q))&&(!S.clube||j.sigla_clube===S.clube)&&+j.preco_base<=S.pmax+1e-9&&j.forca>=S.fmin);
 if(S.tab==='vitrine'){L=L.filter(j=>j.sit&&(j.sit.venda||j.sit.emprestimo));if(S.ocultar)L=L.filter(j=>!OWN.has(j.id));if(S.pagar)L=L.filter(j=>+j.preco_base<=saldo())}
 const o={forca:(a,b)=>b.forca-a.forca,reforco:(a,b)=>ganho(b)-ganho(a)||b.forca-a.forca,pech:(a,b)=>ganho(b)/b.preco_base-ganho(a)/a.preco_base,barato:(a,b)=>a.preco_base-b.preco_base,caro:(a,b)=>b.preco_base-a.preco_base};
 if(S.tab==='meu'){if(S.sit)L=L.filter(j=>S.sit==='NENHUMA'?!LST[j.id]:LST[j.id]===S.sit);const K=Object.keys(POSQ),om={pos:(a,b)=>K.indexOf(a.posicao)-K.indexOf(b.posicao)||b.forca-a.forca,forca:(a,b)=>b.forca-a.forca||K.indexOf(a.posicao)-K.indexOf(b.posicao),valor:(a,b)=>+b.preco_compra-+a.preco_compra||b.forca-a.forca};return L.sort(om[S.mo])}
 return L.sort(o[S.ord])}

/* peças visuais */
function card(j){const m=S.tab==='meu',id=j.id,own=OWN.has(id)&&!m,preco=m?+j.preco_compra:+j.preco_base,caro=!m&&!own&&preco>saldo(),g=m?'':gtxt(j);
 const rb=own?'<em class="rb">NO ELENCO</em>':SAI.has(id)?'<em class="rb v">VENDA</em>':ENT.has(id)?'<em class="rb g">PRANCHETA</em>':m&&LST[id]?`<em class="rb g">${LST[id]==='VENDA'?'À VENDA':'EMPRÉSTIMO'}</em>`:'';
 const bt=m?`<button class="sv" data-s="${id}">${SAI.has(id)?'Cancelar':'Vender'}</button>`:`<span><button class="ib${OBS.has(id)?' on':''}" data-o="${id}" title="Observar">★</button></span>`;
 return `<div class="cd ${tier(j.forca)}${own?' own':''}${SAI.has(id)?' sai':''}${caro?' caro':''}" data-id="${id}">${rb}
 <div class="t"><div><b class="cov">${j.forca}</b><small>${j.posicao}</small></div>${CR(j.sigla_clube,30)}</div>
 <div class="av2">${esc(ini(j.nome))}</div><div class="cnm" title="${esc(j.nome)}">${esc(j.nome)}</div>${!m&&j.sit?`<div style="font-size:10px;text-align:center;font-weight:800;margin-top:3px">${j.sit.venda?'💰':''}${j.sit.emprestimo?'🔁':''} ${esc(j.sit.motivo)}</div>`:''}
 <div class="st">${stats(j).map(([k,v])=>`<span><b>${v}</b>${k}</span>`).join('')}</div>${g?`<i class="gn">${g}</i>`:''}
 <div class="ft"><span class="pr">${brl(preco)}</span>${own?'':bt}</div></div>`}
function linha(j){const m=S.tab==='meu',id=j.id,own=OWN.has(id)&&!m,p=m?+j.preco_compra:+j.preco_base;
 return `<div class="mx-r" data-id="${id}">${CR(j.sigla_clube,24)}<span><b>${esc(j.nome)}</b><br><span class="mut">${esc(j.clube)}${m&&LST[id]?' · <b>'+(LST[id]==='VENDA'?'À venda':'Emprestimo')+'</b>':''}</span></span><span class="mut">${j.posicao}</span>
 <span class="mut">${stats(j).map(([k,v])=>`${k} ${v}`).join(' · ')}</span><b class="hl">${j.forca}</b><span class="${!m&&!own&&p>saldo()?'neg':''}">${brl(p)}</span>
 <span class="x">${own?'<span class="mut">meu</span>':m?`<button class="btn d s" data-s="${id}">${SAI.has(id)?'Cancelar':'Vender'}</button>`:`<span class="mut" style="font-size:11px">${j.sit?esc(j.sit.motivo):''}</span>`}</span></div>`}

function render(){
 /* orçamento */
 const tot=Math.max(.01,saldo()+saiTot()/100),gp=Math.min(100,entTot()/100/tot*100),pj=proj();
 $('#bud').innerHTML=`<div class="row sp"><span class="mut">Orçamento</span><b>${brl(saldo())}</b></div><div class="mx-bar"><i style="width:${gp}%;background:var(--y)"></i><i style="width:${100-gp}%;background:${pj<0?'var(--r)':'var(--g2)'}"></i></div><div class="row sp"><small class="mut">Após a janela</small><b class="${pj<0?'neg':'hl'}">${brl(pj)}</b></div>`;
 /* raio-x */
 $('#xr').innerHTML=Object.keys(POSQ).map(p=>{const f=forcas(p),n=POSQ[p],av=f.length?Math.round(f.slice(0,n).reduce((a,b)=>a+b,0)/Math.min(n,f.length)):0,fal=f.length<DEPTH[p];
  return `<div data-p="${p}" class="${S.pos===p?'on':''}"><small>${PN[p]}</small><b>${av||'—'}</b> <span class="mut">média XI</span><small class="${fal?'w':''}">${f.length}/${DEPTH[p]} no elenco${fal?' · ⚠ carência':''}</small></div>`}).join('');
 /* abas */
 $('#tb').innerHTML=[['vitrine','Vitrine ('+ALL.length+')'],['radar','★ Radar ('+OBS.size+')'],['meu','Meu elenco ('+MINE.length+')']].map(([k,n])=>`<span class="tab${S.tab===k?' on':''}" data-t="${k}">${n}</span>`).join('')+'<span class="tab" data-t="clb">🔎 Clubes</span>';
 $$('#fp span').forEach(s=>s.classList.toggle('on',s.dataset.p===S.pos));
 /* filtros do Meu elenco */
 {const mf=$('#mf'),meu=S.tab==='meu';mf.classList.toggle('hide',!meu);
  if(meu){const nv=MINE.filter(m=>LST[m.jogador_id]==='VENDA').length,ne=MINE.filter(m=>LST[m.jogador_id]==='EMPRESTIMO').length,nn=MINE.length-nv-ne,
   ch=(a,k,l,v)=>`<span data-${a}="${k}" class="${v===k?'on':''}">${l}</span>`,g=(t,h)=>`<div style="margin:4px 0"><small class="mut" style="display:block;margin-bottom:4px">${t}</small><div class="mx-pp">${h}</div></div>`;
   mf.innerHTML=g('Posição',[['','Todas'],...Object.keys(POSQ).map(k=>[k,k])].map(([k,l])=>ch('p',k,l,S.pos)).join(''))
    +g('Lista de negociação',[['','Todos ('+MINE.length+')'],['VENDA','À venda ('+nv+')'],['EMPRESTIMO','Emprestimo ('+ne+')'],['NENHUMA','Fora da lista ('+nn+')']].map(([k,l])=>ch('s',k,l,S.sit)).join(''))
    +g('Ordenar por',[['pos','Posição'],['forca','Overall'],['valor','Valor']].map(([k,l])=>ch('m',k,l,S.mo)).join(''))}}
 /* destaques */
 const lv=ALL.filter(j=>!OWN.has(j.id)&&j.sit&&(j.sit.venda||j.sit.emprestimo)),sp=[];
 if(S.tab==='vitrine'&&lv.length){const a=[...lv].sort((x,y)=>y.forca-x.forca)[0],b=lv.filter(j=>+j.preco_base<=saldo()&&ganho(j)>0).sort((x,y)=>ganho(y)-ganho(x)||y.forca-x.forca)[0],c=lv.filter(j=>ganho(j)>0).sort((x,y)=>ganho(y)/y.preco_base-ganho(x)/x.preco_base)[0];
  [['👑 Craque do mercado',a],['⚡ Reforço imediato',b],['💸 Pechincha',c]].forEach(([t,j])=>j&&sp.push(`<div data-id="${j.id}">${CR(j.sigla_clube,34)}<div><small>${t}</small><b>${esc(j.nome)}</b><br><span class="mut">${j.posicao} · ${j.forca} · ${brl(j.preco_base)}${gtxt(j)?' · '+gtxt(j):''}</span></div></div>`))}
 $('#sp').innerHTML=sp.join('');$('#sp').style.display=sp.length?'':'none';
 /* grade */
 const L=lista(),V=L.slice(0,S.n);
 $('#gr').innerHTML=(V.length?(S.vis==='cartas'?`<div class="mx-g">${V.map(card).join('')}</div>`:`<div class="card" style="padding:6px 10px">${V.map(linha).join('')}</div>`):`<p class="mut">${S.tab==='radar'?'Nada no radar. Toque na ★ de um jogador para observá-lo.':'Nenhum jogador com esses filtros.'}</p>`)+(L.length>S.n?`<p style="text-align:center"><button class="btn d" id="more">Mostrar mais (${L.length-S.n})</button></p>`:'');
 /* prancheta */
 const li=(id,x,v)=>`<div class="mx-li"><span>${esc(x.nome)} <span class="mut">${x.posicao}</span></span><span><b>${brl(v)}</b> <button data-x="${id}">×</button></span></div>`;
 $('#pr').innerHTML=`<h4>Entram (${ENT.size})</h4>${[...ENT].map(id=>li(id,BYID[id],+BYID[id].preco_base)).join('')||'<span class="mut" style="font-size:12px">As compras são feitas direto com o clube.</span>'}
  <h4>Saem (${SAI.size})</h4>${[...SAI].map(id=>li(id,BYID[id],+MBY[id].preco_compra)).join('')||'<span class="mut" style="font-size:12px">Marque vendas em "Meu elenco". A venda devolve o que foi pago.</span>'}
  <h4>Saldo projetado</h4><b class="${pj<0?'neg':'hl'}" style="font-size:20px">${brl(pj)}</b>${pj<0?'<br><span class="neg" style="font-size:12px">Orçamento estourado. Tire alguém ou venda um jogador.</span>':''}`;
 $('#go').disabled=pj<0||!(ENT.size||SAI.size);$('#go').style.opacity=$('#go').disabled?.5:1}

/* gaveta de detalhes */
function radar(A,B){const n=A.length,pt=(i,v)=>{const a=-Math.PI/2+i*2*Math.PI/n,r=62*Math.max(0,v-30)/70;return[(90+r*Math.cos(a)).toFixed(1),(90+r*Math.sin(a)).toFixed(1)]},pl=V=>V.map(([,v],i)=>pt(i,v).join(',')).join(' ');
 return `<svg viewBox="0 0 180 180" width="210" height="210">${[.25,.5,.75,1].map(k=>`<polygon points="${A.map((_,i)=>pt(i,30+70*k).join(',')).join(' ')}" fill="none" stroke="#1f2a3d"/>`).join('')}${A.map(([l],i)=>{const[x,y]=pt(i,110);return`<text x="${x}" y="${y}" text-anchor="middle" dominant-baseline="middle" font-size="10" fill="#8a94a7">${l}</text>`}).join('')}${B?`<polygon points="${pl(B)}" fill="#94a3b822" stroke="#94a3b8" stroke-dasharray="3 2"/>`:''}<polygon points="${pl(A)}" fill="#22ff0033" stroke="#22ff00" stroke-width="2"/></svg>`}
function gaveta(id){const j=BYID[id];if(!j)return;const own=OWN.has(id),mt=MINE.filter(m=>m.posicao===j.posicao).sort((a,b)=>b.forca-a.forca)[0],m=mt&&mt.jogador_id!==id?BYID[mt.jogador_id]:null;
 const A=stats(j),val=(x,l)=>(stats(x).find(s=>s[0]===l)||[0,0])[1],B=m?A.map(([l])=>[l,val(m,l)]):null;
 const rows=[['Força',j.forca,m&&m.forca],...A.map(([l,v])=>[l,v,m&&val(m,l)])].map(([l,v,o])=>`<div class="mx-cmp"><span class="mut">${l}</span><div class="bar"><i style="width:${Math.max(0,(v-30)/.7)}%"></i></div><b class="${o==null?'':v>o?'up':v<o?'dn':''}">${o==null?v:(v-o>0?'+':'')+(v-o)}</b></div>`).join('');
 $('#dr').innerHTML=`<div class="row sp"><h3>${esc(j.nome)}</h3><button class="btn d s" id="dx">Fechar</button></div><div style="max-width:190px;margin:14px auto">${card(j).replace(/data-id/,'data-x')}</div>
 <div style="text-align:center">${radar(A,B)}</div><p class="mut" style="text-align:center;font-size:12px;margin-top:0">${m?`Verde: ${esc(j.nome)} · Cinza: seu melhor ${j.posicao}, ${esc(m.nome)}`:'Você não tem outro jogador nessa posição.'}</p>
 <h4 style="margin:14px 0 4px;color:var(--mut);font-size:12px;text-transform:uppercase">Diferença para ${m?esc(m.nome):'o seu time'}</h4>${rows}
 <p class="mut" style="font-size:12px">${esc(j.clube)} · ${gtxt(j)?'Entraria como titular ('+gtxt(j)+').':'Ficaria no banco.'}</p>
 <div class="row" style="margin-top:14px"><button class="btn d" data-o="${id}">${OBS.has(id)?'★ Observando':'☆ Observar'}</button>${own?'<span class="mut">Já está no seu elenco</span>':`<button class="btn y" data-a="${id}" style="flex:1">${ENT.has(id)?'Remover da prancheta':'Adicionar à prancheta · '+brl(j.preco_base)}</button>`}</div>`;
 $('#dr').classList.add('on');$('#bk').classList.remove('hide')}
const fecha=()=>{$('#cb').classList.remove('on');$('#dr').classList.remove('on');$('#bk').classList.add('hide')};

/* clubes: série -> times -> elenco -> jogador (estatísticas + compra / empréstimo) */
let CLUBES=null;
const ensureClubes=async()=>{if(!CLUBES)CLUBES=(await api('clubes/listar.php')).clubes.map(c=>({...c,id:+c.id}))};
const abrirPainel=()=>{$('#cb').classList.add('on');$('#bk').classList.remove('hide')};
async function abrirClubes(){await ensureClubes();S.cv={n:'series'};cv();abrirPainel()}
async function abrirJogador(id){await ensureClubes();const j=BYID[id];S.cv={n:'jogador',c:+j.clube_id,p:id};cv();abrirPainel()}
const cvh=(t,volta)=>`<div class="row sp" style="margin-bottom:12px"><div class="row" style="gap:8px">${volta?`<button class="btn d s" data-v="${volta}">←</button>`:''}<h3 style="margin:0">${t}</h3></div><button class="btn d s" id="cbx">Fechar</button></div>`;
const tg=j=>j.sit.venda||j.sit.emprestimo?`${j.sit.venda?'💰':''}${j.sit.emprestimo?'🔁':''} ${esc(j.sit.motivo)}`:'🔒 '+esc(j.sit.motivo);
function cv(){const v=S.cv,el=$('#cb');
 if(v.n==='series')return el.innerHTML=cvh('Clubes')+['A','B'].map(d=>`<div class="card" data-sr="${d}" style="cursor:pointer;margin-bottom:10px"><b style="font-size:18px">Série ${d}</b><br><span class="mut">${CLUBES.filter(c=>c.divisao===d).length} times</span></div>`).join('');
 if(v.n==='times')return el.innerHTML=cvh('Série '+v.d,'series')+CLUBES.filter(c=>c.divisao===v.d).map(c=>`<div class="mx-li" data-tm="${c.id}" style="cursor:pointer;padding:9px 4px"><span class="row" style="gap:10px">${CR(c.sigla,26)}<b>${esc(c.nome)}</b>${CAIXA[c.id]?'<span title="Precisa de caixa">💸</span>':''}</span><span class="mut">›</span></div>`).join('')+'<p class="mut" style="font-size:12px">💸 clube precisando de caixa: aceita vender mais jogadores.</p>';
 const c=CLUBES.find(x=>x.id===v.c);
 if(v.n==='elenco'){const J=ALL.filter(j=>+j.clube_id===v.c);
  el.innerHTML=cvh(esc(c.nome),'times')+(CAIXA[c.id]?'<p style="margin:0 0 6px">💸 <b>Precisa de caixa</b> <span class="mut">· aceita vender até alguns titulares</span></p>':'')+'<p class="mut" style="font-size:12px;margin:0">💰 vende · 🔁 empresta · 🔒 não negocia</p>'+Object.keys(POSQ).map(p=>{const L=J.filter(j=>j.posicao===p).sort((a,b)=>b.forca-a.forca);
   return L.length?`<h4 style="margin:12px 0 4px;color:var(--mut);font-size:12px;text-transform:uppercase">${PN[p]}</h4>`+L.map(j=>`<div class="mx-li" data-jg="${j.id}" style="cursor:pointer;padding:8px 4px"><span><b class="hl">${j.forca}</b> ${esc(j.nome)}</span><span class="mut" style="font-size:12px">${OWN.has(j.id)?'no seu elenco':tg(j)}</span></div>`).join(''):''}).join('');return}
 if(v.n==='jogador'){const j=BYID[v.p],x=j.sit,own=OWN.has(v.p),m=MINE.filter(q=>q.posicao===j.posicao).sort((a,b)=>b.forca-a.forca)[0],mb=m&&m.jogador_id!==v.p?BYID[m.jogador_id]:null,val=(q,l)=>(stats(q).find(s=>s[0]===l)||[0,0])[1];
  const rows=[['Força',j.forca,mb&&mb.forca],...stats(j).map(([l,n])=>[l,n,mb&&val(mb,l)])].map(([l,n,o])=>`<div class="mx-cmp"><span class="mut">${l}</span><div class="bar"><i style="width:${Math.max(0,(n-30)/.7)}%"></i></div><b class="${o==null?'':n>o?'up':n<o?'dn':''}">${o==null?n:(n-o>0?'+':'')+(n-o)}</b></div>`).join('');
  const h4=t=>`<h4 style="margin:14px 0 4px;color:var(--mut);font-size:12px;text-transform:uppercase">${t}</h4>`;
  let ac;if(own)ac='<p class="mut">Esse jogador já está no seu elenco.</p>';
  else if(!x.venda&&!x.emprestimo)ac=`<div class="card" style="text-align:center"><b>🔒 Não negociável</b><br><span class="mut" style="font-size:12px">${esc(x.motivo)}. O clube não quer negociar esse jogador.</span></div>`;
  else ac=`<p style="margin:12px 0 0"><b>${esc(x.motivo)}</b> <span class="mut">· ${esc(c.nome)} ${x.venda&&x.emprestimo?'aceita vender ou emprestar':x.venda?'só aceita vender':'só aceita emprestar'}</span></p>`
   +(x.venda?`${h4('Comprar · valor de mercado '+brl(j.preco_base))}<div class="row" style="gap:8px"><input type="number" min="1" step="10" id="ov" value="${j.preco_base}"><button class="btn y" data-of="COMPRA">Fazer oferta</button></div>`:'')
   +(x.emprestimo?`${h4('Empréstimo · até o fim da temporada')}<button class="btn d" data-of="EMPRESTIMO" style="width:100%">Pedir emprestado · taxa ${brl(x.taxa)}</button>`:'');
  el.innerHTML=cvh(esc(j.nome),'elenco')+`<div class="row" style="gap:12px;align-items:center">${CR(j.sigla_clube,40)}<div><b>${esc(j.clube)}</b><br><span class="mut">${j.posicao} · força ${j.forca}</span></div></div>${h4('Estatísticas'+(mb?' · comparado a '+esc(mb.nome):''))}${rows}${ac}`}}
async function ofertar(tipo){const v=S.cv,id=v.p,val=parseFloat(String(($('#ov')||{}).value||0).replace(',','.'));if(tipo==='COMPRA'&&!(val>0))return toast('Informe um valor.',1);
 try{const r=await api('elenco/oferta.php',{method:'POST',body:{equipe_id:EQUIPE.id,jogador_id:id,tipo,valor:val}});
  if(r.aceita){toast(r.mensagem);await recarregar();cv()}else{toast(r.mensagem,1);if(r.contraproposta)$('#ov').value=r.contraproposta}}catch(x){toast(x.message,1)}}

/* ações */
function acao(e){const t=e.target,b=t.closest('button[data-a],button[data-o],button[data-s],button[data-x]');
 if(b){e.stopPropagation();const id=+(b.dataset.a||b.dataset.o||b.dataset.s||b.dataset.x),open=$('#dr').classList.contains('on')&&$('#dr').querySelector('[data-a="'+id+'"]');
  if(b.dataset.a&&!OWN.has(id)){ENT.has(id)?ENT.delete(id):ENT.add(id)}
  else if(b.dataset.o){OBS.has(id)?OBS.delete(id):OBS.add(id);lss()}
  else if(b.dataset.s){SAI.has(id)?SAI.delete(id):SAI.add(id)}
  else if(b.dataset.x){ENT.delete(id);SAI.delete(id)}
  render();if(open)gaveta(id);return}
 const c=t.closest('[data-id]');if(c&&!c.dataset.x){const i=+c.dataset.id;S.tab==='meu'||OWN.has(i)?gaveta(i):abrirJogador(i)}}
async function recarregar(){await header();MINE=(await api('elenco/listar.php',{query:{equipe_id:EQUIPE.id}})).jogadores;MBY={};MINE.forEach(m=>MBY[m.jogador_id]=m);OWN=new Set(MINE.map(m=>m.jogador_id));
 try{LST={};(await api('elenco/gestao.php',{query:{equipe_id:EQUIPE.id}})).jogadores.forEach(j=>{if(j.listagem)LST[j.jogador_id]=j.listagem.tipo})}catch(e){LST={}}
 render()}
async function fechar(){const g=$('#go');g.disabled=true;let v=0,c=0;
 try{for(const id of [...SAI]){await api('elenco/vender.php',{method:'POST',body:{equipe_id:EQUIPE.id,jogador_id:id}});SAI.delete(id);v++}
  for(const id of [...ENT]){await api('elenco/contratar.php',{method:'POST',body:{equipe_id:EQUIPE.id,jogador_id:id}});ENT.delete(id);c++}
  toast(`Negócios fechados: ${c} contratado${c===1?'':'s'}, ${v} vendido${v===1?'':'s'}.`);fecha()}catch(x){toast(x.message,1)}
 await recarregar()}

/* início */
(async()=>{await header();if(!window.EQUIPE){$('#nc').classList.remove('hide');return}
 $('#mx').classList.remove('hide');OBS=new Set(lsg());
 const[a]=await Promise.all([api('jogadores/listar.php'),recarregar()]);ALL=a.jogadores.map(j=>({...j,preco_base:+j.preco_base}));ALL.forEach(j=>BYID[j.id]=j);
 {const sr=await api('elenco/oferta.php',{query:{equipe_id:EQUIPE.id}});CAIXA=sr.caixa||{};ALL.forEach(j=>j.sit=sr.situacoes[j.id]||{venda:false,emprestimo:false,motivo:''})}
 PMIN=Math.floor(Math.min(...ALL.map(j=>j.preco_base)));PMAX=Math.ceil(Math.max(...ALL.map(j=>j.preco_base)));FMIN=Math.min(...ALL.map(j=>j.forca));FMAX=Math.max(...ALL.map(j=>j.forca));
 S.pmax=PMAX;S.fmin=FMIN;
 const f=$('#ff'),p=$('#fpm');f.min=FMIN;f.max=FMAX;f.value=FMIN;p.min=PMIN;p.max=PMAX;p.value=PMAX;$('#fvl').textContent=FMIN;$('#fpl').textContent=brl(PMAX);
 const cl={};ALL.forEach(j=>cl[j.sigla_clube]=j.clube);$('#fc').innerHTML='<option value="">Todos os clubes</option>'+Object.entries(cl).sort((x,y)=>x[1].localeCompare(y[1])).map(([s,n])=>`<option value="${s}">${esc(n)}</option>`).join('');
 $('#fp').innerHTML=[['','Todas'],...Object.keys(POSQ).map(k=>[k,k])].map(([k,n])=>`<span data-p="${k}">${n}</span>`).join('');
 const rr=()=>{S.n=60;render()};
 $('#fq').oninput=e=>{S.q=e.target.value.toLowerCase();rr()};$('#fc').onchange=e=>{S.clube=e.target.value;rr()};
 f.oninput=e=>{S.fmin=+e.target.value;$('#fvl').textContent=S.fmin;rr()};p.oninput=e=>{S.pmax=+e.target.value;$('#fpl').textContent=brl(S.pmax);rr()};
 $('#fo').onchange=e=>{S.ord=e.target.value;rr()};$('#fa').onchange=e=>{S.pagar=e.target.checked;rr()};$('#fh').onchange=e=>{S.ocultar=e.target.checked;rr()};
 $('#vc').onclick=()=>{S.vis='cartas';render()};$('#vl').onclick=()=>{S.vis='lista';render()};
 $('#fp').onclick=e=>{if(e.target.dataset.p!==undefined){S.pos=e.target.dataset.p;rr()}};
 $('#xr').onclick=e=>{const d=e.target.closest('[data-p]');if(d){S.pos=S.pos===d.dataset.p?'':d.dataset.p;S.tab='vitrine';rr()}};
 $('#mf').onclick=e=>{const t=e.target;if(t.dataset.p!==undefined)S.pos=t.dataset.p;else if(t.dataset.s!==undefined)S.sit=t.dataset.s;else if(t.dataset.m)S.mo=t.dataset.m;else return;rr()};
 $('#sp').onclick=acao;$('#tb').onclick=e=>{if(e.target.dataset.t==='clb')return abrirClubes();if(e.target.dataset.t){S.tab=e.target.dataset.t;rr()}};
 $('#gr').onclick=e=>{if(e.target.id==='more'){S.n+=60;return render()}acao(e)};$('#pr').onclick=acao;$('#dr').onclick=e=>{if(e.target.id==='dx')return fecha();acao(e)};
 $('#cb').onclick=e=>{const t=e.target,g=q=>t.closest(q);if(t.id==='cbx')return fecha();let k;
  if(k=g('[data-v]'))S.cv=k.dataset.v==='series'?{n:'series'}:k.dataset.v==='times'?{n:'times',d:CLUBES.find(c=>c.id===S.cv.c).divisao}:{n:'elenco',c:S.cv.c};
  else if(k=g('[data-sr]'))S.cv={n:'times',d:k.dataset.sr};else if(k=g('[data-tm]'))S.cv={n:'elenco',c:+k.dataset.tm};
  else if(k=g('[data-jg]'))S.cv={n:'jogador',c:S.cv.c,p:+k.dataset.jg};else if(k=g('[data-of]'))return ofertar(k.dataset.of);else return;cv()};
 $('#bk').onclick=fecha;document.onkeydown=e=>{if(e.key==='Escape')fecha()};$('#go').onclick=fechar;render()})();
</script>
<?php rodape();