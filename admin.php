<?php require __DIR__.'/inc/layout.php'; topo('Admin','admin.php'); ?>
<style>
header.top{display:none!important}
body{background:radial-gradient(1200px 600px at 10% -10%,#16304a55,transparent),radial-gradient(900px 500px at 100% 100%,#2a1b5555,transparent),#070b14!important}
main{max-width:1440px!important;padding:22px!important}
@keyframes adUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
@keyframes adPulse{0%{box-shadow:0 0 0 0 #22c55e99}100%{box-shadow:0 0 0 12px #22c55e00}}
@keyframes adOrb{50%{transform:translate(40px,-30px) scale(1.2)}}
@keyframes adBar{from{height:0}}
@keyframes adShine{to{background-position:200% 0}}
@keyframes adPop{from{opacity:0;transform:scale(.85) translateY(20px)}to{opacity:1;transform:none}}
@keyframes adRow{from{opacity:0;transform:translateX(-24px)}to{opacity:1;transform:none}}
.ad-in{animation:adUp .6s both;animation-delay:calc(var(--i,0)*90ms)}
.ad-orb{position:fixed;border-radius:50%;filter:blur(110px);opacity:.3;pointer-events:none;z-index:-1;animation:adOrb 16s ease-in-out infinite}
.ad{display:grid;grid-template-columns:236px 1fr;gap:22px;align-items:start}
.ad-side{position:sticky;top:22px;display:flex;flex-direction:column;gap:18px;padding:18px;border-radius:22px;background:linear-gradient(180deg,#111b30cc,#0b1222cc);border:1px solid #ffffff14;backdrop-filter:blur(14px);box-shadow:0 20px 50px #0008}
.ad-logo{display:flex;align-items:center;gap:12px;padding-bottom:16px;border-bottom:1px solid #ffffff12}
.ad-logo span{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:24px;background:linear-gradient(135deg,#a3e635,#22d3ee);box-shadow:0 6px 20px #22d3ee55}
.ad-logo b{display:block;letter-spacing:.06em}.ad-logo small{color:var(--mut)}
#tabs{display:flex;flex-direction:column;gap:6px}
.ad-tab{display:flex;align-items:center;gap:10px;padding:13px 14px;border-radius:14px;cursor:pointer;font-weight:700;color:#94a3b8;transition:.25s;position:relative}
.ad-tab:hover{color:#fff;background:#ffffff0c;transform:translateX(4px)}
.ad-tab.on{color:#fff;background:linear-gradient(90deg,#a3e63526,#22d3ee14);box-shadow:inset 0 0 0 1px #a3e63540}
.ad-tab.on:before{content:"";position:absolute;left:-18px;top:20%;bottom:20%;width:4px;border-radius:4px;background:linear-gradient(#a3e635,#22d3ee);box-shadow:0 0 14px #a3e635}
.ad-sfoot{margin-top:auto;display:flex;flex-direction:column;gap:12px}
.ad-main{min-width:0}
.ad-top{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:20px}
.ad-top small{color:var(--mut);text-transform:capitalize}
.ad-top h1{margin:2px 0 0;font-size:34px;letter-spacing:-1px;background:linear-gradient(90deg,#fff,#a3e635 60%,#22d3ee);-webkit-background-clip:text;background-clip:text;color:transparent}
.ad-live{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:800;color:#22c55e;padding:7px 12px;border-radius:99px;background:#22c55e14;border:1px solid #22c55e40;width:fit-content}.ad-live i{width:9px;height:9px;border-radius:50%;background:#22c55e;animation:adPulse 1.6s infinite}
.ad-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:18px}
.ad-k{position:relative;overflow:hidden;padding:20px;border-radius:20px;border:1px solid #ffffff12;background:linear-gradient(160deg,color-mix(in srgb,var(--c) 14%,#131c30),#0e1524 70%);transition:.35s}
.ad-k:before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 100% 0,color-mix(in srgb,var(--c) 30%,transparent),transparent 55%);opacity:.7}
.ad-k:hover{transform:translateY(-6px);box-shadow:0 18px 40px color-mix(in srgb,var(--c) 28%,transparent);border-color:color-mix(in srgb,var(--c) 60%,transparent)}
.ad-k:after{content:attr(data-i);position:absolute;right:16px;top:16px;width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:22px;background:color-mix(in srgb,var(--c) 20%,#0b1220);border:1px solid color-mix(in srgb,var(--c) 45%,transparent);transition:.4s}
.ad-k:hover:after{transform:rotate(-12deg) scale(1.15)}
.ad-k small{position:relative;color:#94a3b8;text-transform:uppercase;letter-spacing:.1em;font-size:11px;font-weight:700}
.ad-k b{position:relative;display:block;font-size:40px;margin-top:14px;font-weight:900;letter-spacing:-1px;color:#fff;text-shadow:0 0 24px color-mix(in srgb,var(--c) 70%,transparent)}
.ad-g{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:14px}.ad-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px}
.ad-box{position:relative;padding:22px;border-radius:20px;border:1px solid #ffffff12;background:linear-gradient(160deg,#131c30cc,#0c1425cc);backdrop-filter:blur(10px);box-shadow:0 10px 30px #0005;margin-bottom:14px}
.ad-g .ad-box,.ad-2 .ad-box{margin-bottom:0}
.ad-box:before{content:"";position:absolute;left:22px;right:22px;top:0;height:2px;border-radius:2px;background:linear-gradient(90deg,transparent,#a3e635,#22d3ee,transparent);opacity:.5}
.ad-box h3{margin:0 0 16px;font-size:16px;letter-spacing:.02em}
.ad-bars{display:flex;align-items:flex-end;gap:12px;height:190px;padding-top:10px}
.ad-b{flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;height:100%;gap:6px;font-size:12px;color:var(--mut)}
.ad-b i{display:block;width:100%;max-width:46px;border-radius:12px 12px 5px 5px;background:linear-gradient(180deg,#a3e635,#22d3ee);box-shadow:0 0 18px #22d3ee40;animation:adBar .9s cubic-bezier(.2,.9,.3,1) both;transition:.25s}
.ad-b:hover i{filter:brightness(1.35);transform:scaleY(1.05)}.ad-b b{color:#fff;font-size:13px}
.ad-don{display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap;min-height:170px}.ad-don svg{width:150px;transform:rotate(-90deg);filter:drop-shadow(0 0 12px #a3e63566)}
.ad-don circle{fill:none;stroke-width:12;stroke-linecap:round}.ad-don .fg{transition:stroke-dashoffset 1.4s cubic-bezier(.2,.8,.2,1)}
.ad-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.ad-bar input,.ad-f input,.ad-f textarea,.ad-t select,.ad-mb input,.ad-mb select{padding:12px 16px;border-radius:14px;border:1px solid #ffffff1f;background:#0a1020;color:#fff;font:inherit;box-sizing:border-box;outline:0;transition:.2s}
.ad-bar input{flex:1;min-width:220px;font-size:15px}.ad-f input,.ad-f textarea,.ad-mb input{width:100%;margin-bottom:8px}.ad-t select{padding:8px 12px}
.ad-bar input:focus,.ad-f input:focus,.ad-f textarea:focus,.ad-mb input:focus{border-color:#a3e635;box-shadow:0 0 0 4px #a3e63522}
.ad-btn{padding:12px 22px;border:0;border-radius:99px;font-weight:900;cursor:pointer;color:#06210f;background:linear-gradient(135deg,#a3e635,#22d3ee);box-shadow:0 6px 18px #22d3ee33;transition:.25s}.ad-btn:hover{transform:translateY(-2px);box-shadow:0 10px 26px #22d3ee55}
.ad-t{width:100%;border-collapse:separate;border-spacing:0 8px}.ad-t th{text-align:left;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.1em;padding:0 14px 2px}
.ad-t td{padding:13px 14px;background:#0f1729;border-top:1px solid #ffffff0d;border-bottom:1px solid #ffffff0d;transition:.2s}.ad-t td:first-child{border-left:1px solid #ffffff0d;border-radius:14px 0 0 14px}.ad-t td:last-child{border-right:1px solid #ffffff0d;border-radius:0 14px 14px 0;text-align:right;white-space:nowrap}
.ad-t tr.r{animation:adRow .45s both;animation-delay:calc(var(--i,0)*35ms)}.ad-t tr.r:hover td{background:#16233b;border-color:#a3e63540}
.ad-av{display:inline-grid;place-items:center;width:40px;height:40px;border-radius:14px;font-weight:900;color:#fff;margin-right:12px;vertical-align:middle;box-shadow:0 4px 14px #0006;transition:.35s}.ad-t tr:hover .ad-av{transform:rotate(-8deg) scale(1.12)}
.ad-tag{display:inline-block;padding:3px 11px;border-radius:99px;font-size:11px;font-weight:800;background:#ffffff14}.ad-tag.a{background:#facc1526;color:#facc15}.ad-tag.g{background:#22c55e26;color:#4ade80}
.ad-i{border:0;background:#ffffff10;border-radius:12px;padding:9px 11px;cursor:pointer;font-size:16px;transition:.2s;color:#fff}.ad-i:hover{background:#ffffff25;transform:scale(1.15) rotate(-8deg)}
.ad-m{position:fixed;inset:0;z-index:200;display:grid;place-items:center;background:#02040acc;backdrop-filter:blur(8px);animation:adUp .25s both}
.ad-mb{width:min(460px,92vw);padding:26px;border-radius:24px;border:1px solid #ffffff1f;background:linear-gradient(160deg,#16213a,#0b1220);box-shadow:0 30px 80px #000a;animation:adPop .35s both}
.ad-mb h3{margin:0 0 14px}.ad-mb label{display:block;margin:10px 0 4px;color:var(--mut);font-size:12px;text-transform:uppercase;letter-spacing:.06em}
.ad-toast{position:fixed;left:50%;bottom:26px;transform:translateX(-50%);z-index:300;padding:14px 24px;border-radius:99px;font-weight:800;background:#0b1220;border:1px solid #22c55e;box-shadow:0 10px 30px #000a;animation:adUp .3s both}.ad-toast.e{border-color:#f87171}
.tl{position:relative;padding-left:24px;max-height:440px;overflow:auto}.tl:before{content:"";position:absolute;left:8px;top:6px;bottom:6px;width:2px;background:linear-gradient(#a3e635,#22d3ee22)}
.tl-i{position:relative;padding:10px 0 10px 14px;animation:adRow .45s both;animation-delay:calc(var(--i,0)*40ms);border-bottom:1px dashed #ffffff0d}.tl-i:before{content:"";position:absolute;left:-20px;top:17px;width:10px;height:10px;border-radius:50%;background:#a3e635;box-shadow:0 0 0 4px #a3e63522;animation:adPulse 2.4s infinite}
.tl-i.exclusao:before{background:#f87171}.tl-i.titulo:before{background:#facc15}.tl-i.admin:before{background:#a78bfa}.tl-i small{display:block;color:var(--mut)}
.ad-dest{display:grid;grid-template-columns:1fr;gap:10px}.ad-d{display:grid;grid-template-columns:auto 1fr;gap:2px 14px;align-items:center;padding:14px 16px;border-radius:16px;background:#0f1729;border:1px solid #ffffff0d;transition:.3s}.ad-d:hover{transform:translateX(6px);border-color:#facc1566;box-shadow:0 8px 24px #facc1518}.ad-d span{grid-row:span 2;font-size:32px}.ad-d small{color:var(--mut);text-transform:uppercase;font-size:10px;letter-spacing:.1em}
.ad-sw{width:64px;height:32px;border-radius:99px;background:#334155;position:relative;cursor:pointer;transition:.3s;flex:none}.ad-sw:after{content:"";position:absolute;top:4px;left:4px;width:24px;height:24px;border-radius:50%;background:#fff;transition:.3s}.ad-sw.on{background:#f87171;box-shadow:0 0 20px #f8717188}.ad-sw.on:after{left:36px}
.ad-sys{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px}.ad-sy{padding:16px;border-radius:16px;background:#0f1729;border:1px solid #ffffff0d}.ad-sy small{color:var(--mut);font-size:10px;text-transform:uppercase;letter-spacing:.1em}.ad-sy b{display:block;margin:4px 0}
.ad-pg{height:8px;border-radius:99px;background:#1e293b;margin:8px 0;overflow:hidden}.ad-pg i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#22c55e,#facc15);transition:width 1.2s}
.ad-err{font:12px/1.5 ui-monospace,monospace;color:#fca5a5;background:#1a0d10;border:1px solid #f8717126;border-radius:14px;padding:12px;max-height:150px;overflow:auto;white-space:pre-wrap}
@media(max-width:900px){.ad{grid-template-columns:1fr}.ad-side{position:static;flex-direction:row;flex-wrap:wrap;align-items:center}.ad-logo{border:0;padding:0}#tabs{flex-direction:row;overflow:auto;flex:1}.ad-tab.on:before{display:none}.ad-sfoot{margin:0;flex-direction:row;align-items:center}.ad-g,.ad-2{grid-template-columns:1fr}.ad-t .h{display:none}}
</style>
<i class="ad-orb" style="width:380px;height:380px;background:#22d3ee;left:-100px;top:80px"></i><i class="ad-orb" style="width:340px;height:340px;background:#a3e635;right:-80px;top:360px;animation-delay:-5s"></i><i class="ad-orb" style="width:300px;height:300px;background:#a78bfa;left:40%;bottom:-100px;animation-delay:-9s"></i>
<div class="ad" id="ad"><div class="ad-box">Carregando painel...</div></div>
<script>
let D=null,P=null,Q='',TM,TAB='geral',A0=1;
const TABS=[['geral','📊 Visão geral'],['eng','🔥 Engajamento'],['car','🏆 Modo carreira'],['adm','🛠️ Administração']];
const COR=['#ef4444','#f97316','#eab308','#22c55e','#06b6d4','#6366f1','#a855f7','#ec4899'],ICO={cadastro:'🆕',carreira:'🎮',titulo:'🏆',exclusao:'🗑️',admin:'⚙️'};
const cor=s=>COR[[...s].reduce((a,c)=>a+c.charCodeAt(0),0)%COR.length];
const dt=s=>{s=String(s);const [d,h]=s.split(' ');return d.split('-').reverse().join('/')+' '+(h||'').slice(0,5)};
const dia=d=>{const [y,m,x]=d.split('-');return x+'/'+m};
function toast(t,e){const x=document.createElement('div');x.className='ad-toast'+(e?' e':'');x.textContent=t;document.body.appendChild(x);setTimeout(()=>x.remove(),3200)}
function conta(el){const f=+el.dataset.v,a=+el.dataset.a||0,t0=performance.now();(function s(t){const p=Math.min(1,(t-t0)/1100),e=1-Math.pow(1-p,4);el.textContent=Math.round(a+(f-a)*e).toLocaleString('pt-BR');if(p<1)requestAnimationFrame(s)})(t0)}
const ad=()=>A0?'ad-in':'';
const kp=a=>`<div class="ad-kpis">${a.map(([n,i,v,c],k)=>`<div class="ad-k ${ad()}" style="--i:${k+1};--c:${c}" data-i="${i}"><small>${n}</small><b data-v="${v}" data-a="${A0?0:v}">0</b></div>`).join('')}</div>`;
const bar=o=>{const v=Object.entries(o),m=Math.max(1,...v.map(x=>x[1]));return `<div class="ad-bars">${v.map(([d,c])=>`<div class="ad-b" title="${c}"><b>${c}</b><i style="height:${Math.max(4,c/m*100)}%"></i><span>${dia(d)}</span></div>`).join('')}</div>`};
const box=(t,h,i=0)=>`<div class="ad-box ${ad()}" style="--i:${i}"><h3>${t}</h3>${h}</div>`;
const tl=(a,v=0)=>`<div class="tl">${a.map((e,i)=>`<div class="tl-i ${e.tipo}" style="--i:${i}">${ICO[e.tipo]||'•'} ${esc(e.texto)}<small>${dt(e.quando)}</small></div>`).join('')||'<p class="mut">Nada por aqui ainda.</p>'}</div>`;
function rosca(){const t=D.totais,p=t.usuarios?t.jogadores_ativos/t.usuarios:0,C=2*Math.PI*52;return `<div class="ad-don"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52" stroke="#1e293b"/><circle class="fg" id="fg" cx="60" cy="60" r="52" stroke="#a3e635" stroke-dasharray="${C}" stroke-dashoffset="${C}" data-t="${C*(1-p)}"/></svg><div><b style="font-size:32px;color:#a3e635">${Math.round(p*100)}%</b><div class="mut">com carreira ativa<br>${t.jogadores_ativos} de ${t.usuarios}</div></div></div>`}
function linhas(){return D.usuarios.map((u,i)=>`<tr class="r" style="--i:${Math.min(i,20)}"><td><span class="ad-av" style="background:${cor(u.nome)}">${esc(u.nome.slice(0,2).toUpperCase())}</span><b>${esc(u.nome)}</b> ${u.admin?'<span class="ad-tag a">ADMIN</span>':''}</td><td class="h mut">${esc(u.email)}</td><td class="h">${u.clube?`<span class="ad-tag g">${esc(u.clube)}</span>`:'<span class="mut">—</span>'}</td><td class="h">${u.carreiras}</td><td class="h mut">${dt(u.criado_em).slice(0,10)}</td><td><button class="ad-i" title="Trocar senha" data-s="${u.id}" data-n="${esc(u.nome)}">🔑</button> ${u.admin?'':`<button class="ad-i" title="Excluir" data-x="${u.id}" data-n="${esc(u.nome)}">🗑️</button>`}</td></tr>`).join('')||'<tr><td colspan="6" class="mut" style="text-align:center;padding:30px">Nenhum usuário encontrado.</td></tr>'}
const SEL=(a,v,at)=>`<select ${at}>${['AGUARDANDO','EM_ANDAMENTO','FINALIZADA'].map(x=>`<option${x===v?' selected':''}>${x}</option>`).join('')}</select>`;

const V={
 geral(){const t=D.totais,d=P.destaques;return kp([['Usuários','👥',t.usuarios,'#22d3ee'],['Novos (7 dias)','🚀',t.novos7,'#a3e635'],['Carreiras ativas','🎮',t.carreiras_ativas,'#facc15'],['Partidas jogadas','⚽',t.partidas,'#f472b6'],['Títulos','🏆',t.titulos,'#fb923c']])
  +`<div class="ad-g">${box('📈 Novos cadastros (7 dias)',bar(D.cadastros),3)}${box('🎯 Engajamento',rosca(),4)}</div>`
  +`<div class="ad-2">${box('🕒 Atividades recentes',tl(P.eventos),5)}${box('⭐ Destaques',`<div class="ad-dest"><div class="ad-d"><span>🧑‍💼</span><b>${d.tecnico?esc(d.tecnico.nome)+' · '+d.tecnico.n+' título(s)':'—'}</b><small>Técnico com mais títulos</small></div><div class="ad-d"><span>🛡️</span><b>${d.clube?esc(d.clube.nome)+' · '+d.clube.n+' carreira(s)':'—'}</b><small>Clube mais escolhido</small></div><div class="ad-d"><span>⚡</span><b>${d.jogador?esc(d.jogador.nome)+' ('+d.jogador.forca+')':'—'}</b><small>${d.jogador?esc(d.jogador.clube):'Jogador mais forte'}</small></div></div>`,6)}</div>`},
 eng(){return kp([['Acessos hoje','🔑',P.hoje,'#22d3ee'],['Usuários hoje','🙋',P.unicos_hoje,'#a3e635'],['Ativos (7 dias)','🔥',P.unicos7,'#facc15'],['Acessos (7 dias)','📶',P.total7,'#f472b6']])
  +`<div class="ad-2">${box('📶 Acessos por dia',bar(P.acessos),3)}${box('🏅 Jogadores mais ativos',`<div class="tl">${P.top.map((u,i)=>`<div class="tl-i" style="--i:${i}"><b>${i+1}º ${esc(u.nome)}</b> · ${u.n} acesso(s)<small>último: ${dt(u.ultimo)}</small></div>`).join('')||'<p class="mut">Os acessos passam a ser contados a partir de agora.</p>'}</div>`,4)}</div>`},
 car(){const t=P.totais;return kp([['Clubes','🛡️',t.clubes,'#22d3ee'],['Temporadas em andamento','📅',t.temporadas,'#a3e635'],['Títulos Brasileirão','🥇',t.liga,'#facc15'],['Títulos Copa do Brasil','🏆',t.copa,'#93c5fd']])
  +`<div class="ad-2">${box('👑 Ranking geral de títulos',`<div class="tl">${P.ranking.map((u,i)=>`<div class="tl-i titulo" style="--i:${i}"><b>${['🥇','🥈','🥉'][i]||(i+1)+'º'} ${esc(u.nome)}</b> · ${u.n} título(s)</div>`).join('')||'<p class="mut">Ninguém ganhou títulos ainda.</p>'}</div>`,3)}
  ${box('🛡️ Clubes <button class="ad-btn" style="float:right;padding:6px 14px" data-cn>＋ Novo</button> <button class="ad-btn" style="float:right;padding:6px 14px;margin-right:8px" data-jg>⚽ Jogadores</button>',`<table class="ad-t"><tbody>${P.clubes.map(c=>`<tr class="r"><td><b>${esc(c.nome)}</b> <span class="mut">${esc(c.sigla)}</span></td><td class="mut">${c.jogadores} jog. · ${c.ativas} técnico(s)</td><td><button class="ad-i" data-ce="${c.id}" data-n="${esc(c.nome)}" data-sg="${esc(c.sigla)}">✏️</button></td></tr>`).join('')}</tbody></table>`,4)}</div>`
  +box('📅 Temporadas e competições',`<div style="overflow:auto"><table class="ad-t"><thead><tr><th>Temporada</th><th>Técnico</th><th>Brasileirão</th><th>Copa do Brasil</th><th>Campeão da Copa</th></tr></thead><tbody>${P.competicoes.map((c,i)=>`<tr class="r" style="--i:${Math.min(i,15)}"><td><b>${c.ano}</b> <span class="mut">#${c.numero}</span></td><td>${esc(c.usuario)}</td><td>${SEL(0,c.status,'data-ts="'+c.id+'"')}</td><td>${c.copa_id?SEL(0,c.copa_status,'data-cs="'+c.copa_id+'"'):'—'}</td><td class="mut">${esc(c.campeao||'—')}</td></tr>`).join('')}</tbody></table></div>`,5)},
 adm(){const s=P.sistema,pct=s.disco_total_gb?Math.round(s.disco_usado_gb/s.disco_total_gb*100):0;
  return `<div class="ad-box ${ad()}" style="--i:1;margin-bottom:12px"><h3>👤 Usuários <span class="mut">(${D.usuarios.length} exibidos)</span></h3><div class="ad-bar"><input id="q" placeholder="🔍 Pesquisar por nome ou e-mail..." value="${esc(Q)}"><button class="ad-btn" id="novo">＋ Novo usuário</button></div><table class="ad-t"><thead><tr><th>Usuário</th><th class="h">E-mail</th><th class="h">Clube atual</th><th class="h">Carreiras</th><th class="h">Cadastro</th><th></th></tr></thead><tbody id="tb">${linhas()}</tbody></table></div>`
  +`<div class="ad-2">${box('📢 Central de avisos',`<div class="ad-f"><input id="at" placeholder="Título do aviso" maxlength="120"><textarea id="ax" rows="3" placeholder="Mensagem para todos os jogadores"></textarea><button class="ad-btn" data-ap style="width:100%">Publicar aviso</button></div>${P.avisos.map(a=>`<div class="tl-i" style="padding-left:0">${a.ativo==1?'🟢':'⚪'} <b>${esc(a.titulo)}</b> ${a.ativo==1?`<button class="ad-i" data-ar="${a.id}" title="Remover">✖</button>`:''}<small>${dt(a.criado_em)} · ${esc(a.texto).slice(0,80)}</small></div>`).join('')}`,2)}
  ${box('🚧 Modo manutenção',`<div style="display:flex;align-items:center;gap:16px"><div class="ad-sw ${P.manutencao?'on':''}" data-mt></div><div><b>${P.manutencao?'ATIVO — jogadores bloqueados':'Desativado'}</b><div class="mut">Ao ativar, só o admin consegue entrar no jogo.</div></div></div>`,3)}</div>`
  +box('🖥️ Monitoramento do sistema',`<div class="ad-sys"><div class="ad-sy"><small>Banco de dados</small><b style="color:${s.db_ok?'#22c55e':'#f87171'}">${s.db_ok?'● Online':'● Offline'}</b><span class="mut">${s.db_ms} ms · v${esc(s.db_versao)}</span></div><div class="ad-sy"><small>Servidor</small><b style="color:#22c55e">● Online</b><span class="mut">PHP ${esc(s.php)} · ${esc(s.servidor)}</span></div><div class="ad-sy"><small>Última atualização</small><b>${s.atualizado?dt(s.atualizado):'—'}</b><span class="mut">arquivos do sistema</span></div><div class="ad-sy"><small>Armazenamento</small><b>${s.disco_usado_gb} / ${s.disco_total_gb} GB</b><div class="ad-pg"><i style="width:${pct}%"></i></div><span class="mut">Banco: ${s.db_mb} MB</span></div></div><h3 style="margin:16px 0 8px">⚠️ Erros recentes</h3><div class="ad-err">${s.erros.length?esc(s.erros.join('\n')):'Nenhum erro encontrado'+(s.log?'':' (error_log do PHP não configurado)')+'.'}</div>`,4)
  +box('📜 Histórico administrativo',tl(P.historico.map(h=>({tipo:h.tipo,texto:h.texto,quando:h.quando}))),5)}
};
async function load(first){A0=first?1:0;const y=scrollY;
 if(TAB==='geral'){[D,P]=await Promise.all([api('admin/dados.php'),api('admin/painel.php',{query:{s:'atividade'}})])}
 else if(TAB==='adm'){[D,P]=await Promise.all([api('admin/dados.php',{query:{q:Q}}),api('admin/painel.php',{query:{s:'adm'}})])}
 else P=await api('admin/painel.php',{query:{s:TAB}});
 $('#pn').innerHTML=V[TAB]();$$('.ad-k b').forEach(conta);const f=$('#fg');if(f)setTimeout(()=>f.style.strokeDashoffset=f.dataset.t,150);scrollTo(0,y)}
const TT={geral:'Visão geral',eng:'Engajamento',car:'Modo carreira',adm:'Administração'};
function shell(){$('#ad').innerHTML=`<aside class="ad-side ad-in"><div class="ad-logo"><span>⚽</span><div><b>NA GAVETA</b><small>Painel Admin</small></div></div><nav id="tabs">${TABS.map(([k,n])=>`<div class="ad-tab${k===TAB?' on':''}" data-tab="${k}">${n}</div>`).join('')}</nav><div class="ad-sfoot"><span class="ad-live"><i></i>AO VIVO</span><button class="ad-btn" onclick="sair()">⏻ Sair</button></div></aside><section class="ad-main"><div class="ad-top ad-in"><div><small>${new Date().toLocaleDateString('pt-BR',{weekday:'long',day:'numeric',month:'long',year:'numeric'})} · Bem-vindo, Administrador</small><h1 id="ttl">${TT[TAB]}</h1></div></div><div id="pn"></div></section>`}
function modal(h){const m=document.createElement('div');m.className='ad-m';m.innerHTML=`<div class="ad-mb">${h}</div>`;m.onclick=e=>{if(e.target===m)m.remove()};document.body.appendChild(m);const i=m.querySelector('input');if(i)i.focus();return m}
const gera=()=>Math.random().toString(36).slice(2,10),$m=(m,s)=>m.querySelector(s);
async function J(b,msg,m){try{const r=await api('admin/jogo.php',{method:'POST',body:b});if(m)m.remove();toast(r.mensagem||msg);load(0)}catch(e){toast(e.message,1)}}
function formSenha(id,n){const m=modal(`<h3>🔑 Trocar senha de ${esc(n)}</h3><label>Nova senha</label><input id="ns" type="text" placeholder="mínimo 6 caracteres"><div style="display:flex;gap:8px;margin-top:16px"><button class="ad-btn" id="sv" style="flex:1">Salvar</button><button class="ad-i" id="gr">🎲</button></div>`);
 $m(m,'#gr').onclick=()=>$m(m,'#ns').value=gera();
 $m(m,'#sv').onclick=async()=>{try{await api('admin/usuario.php',{method:'POST',body:{acao:'senha',id,senha:$m(m,'#ns').value}});m.remove();toast('Senha alterada!');load(0)}catch(e){toast(e.message,1)}}}
function formNovo(){const m=modal(`<h3>＋ Novo usuário</h3><label>Nome</label><input id="nn"><label>E-mail</label><input id="ne" type="email"><label>Senha</label><input id="np" type="text" placeholder="mínimo 6 caracteres"><div style="display:flex;gap:8px;margin-top:16px"><button class="ad-btn" id="sv" style="flex:1">Criar usuário</button><button class="ad-i" id="gr">🎲</button></div>`);
 $m(m,'#gr').onclick=()=>$m(m,'#np').value=gera();
 $m(m,'#sv').onclick=async()=>{try{await api('admin/usuario.php',{method:'POST',body:{acao:'criar',nome:$m(m,'#nn').value,email:$m(m,'#ne').value,senha:$m(m,'#np').value}});m.remove();toast('Usuário criado!');load(0)}catch(e){toast(e.message,1)}}}
function formClube(id,n,sg){const m=modal(`<h3>${id?'✏️ Editar clube':'＋ Novo clube'}</h3><label>Nome</label><input id="cn" value="${n||''}"><label>Sigla</label><input id="cs" maxlength="10" value="${sg||''}"><button class="ad-btn" id="sv" style="width:100%;margin-top:16px">Salvar</button>`);
 $m(m,'#sv').onclick=()=>J({acao:id?'clube_editar':'clube_criar',id,nome:$m(m,'#cn').value,sigla:$m(m,'#cs').value},'',m)}
async function formJog(q=''){const r=await api('admin/painel.php',{query:{s:'jogadores',q}}),m=modal(`<h3>⚽ Jogadores</h3><input id="jq" placeholder="🔍 nome ou clube" value="${esc(q)}"><div style="max-height:50vh;overflow:auto;margin-top:10px">${r.jogadores.map(j=>`<div class="tl-i" style="padding-left:0;display:flex;gap:6px;align-items:center;flex-wrap:wrap"><div style="flex:1;min-width:130px"><b>${esc(j.nome)}</b><small>${j.posicao} · ${esc(j.clube)}</small></div><input type="number" min="1" max="99" value="${j.forca}" style="width:64px;margin:0" data-f><input type="number" min="0" value="${j.preco_base}" style="width:90px;margin:0" data-p><input type="checkbox" ${j.ativo==1?'checked':''} data-a style="width:auto;margin:0"><button class="ad-i" data-j="${j.id}">💾</button></div>`).join('')||'<p class="mut">Nenhum jogador.</p>'}</div><p class="mut" style="font-size:12px">Campos: força · preço · ativo</p>`);
 let t;$m(m,'#jq').oninput=e=>{clearTimeout(t);t=setTimeout(()=>{m.remove();formJog(e.target.value)},400)};
 m.onclick=async e=>{if(e.target===m)return m.remove();const b=e.target.closest('[data-j]');if(!b)return;const r=b.parentElement;try{await api('admin/jogo.php',{method:'POST',body:{acao:'jogador_editar',id:+b.dataset.j,forca:+r.querySelector('[data-f]').value,preco_base:+r.querySelector('[data-p]').value,ativo:r.querySelector('[data-a]').checked}});toast('Jogador atualizado!')}catch(x){toast(x.message,1)}}}
document.addEventListener('input',e=>{if(e.target.id==='q'){Q=e.target.value;clearTimeout(TM);TM=setTimeout(async()=>{D=await api('admin/dados.php',{query:{q:Q}});$('#tb').innerHTML=linhas()},300)}});
document.addEventListener('change',e=>{const t=e.target;if(t.dataset.ts)J({acao:'temporada_status',id:+t.dataset.ts,status:t.value});if(t.dataset.cs)J({acao:'copa_status',id:+t.dataset.cs,status:t.value})});
document.addEventListener('click',async e=>{const g=s=>e.target.closest(s);let t;
 if(t=g('[data-tab]')){TAB=t.dataset.tab;$('#ttl').textContent=TT[TAB];$$('.ad-tab').forEach(x=>x.classList.toggle('on',x===t));return load(1).catch(x=>toast(x.message,1))}
 if(g('#novo'))return formNovo();if(t=g('[data-s]'))return formSenha(+t.dataset.s,t.dataset.n);
 if(t=g('[data-x]')){if(confirm('Excluir o usuário '+t.dataset.n+' e TODOS os dados dele (carreiras, elenco, partidas)? Não dá para desfazer.')){try{await api('admin/usuario.php',{method:'POST',body:{acao:'excluir',id:+t.dataset.x}});toast('Usuário excluído.');load(0)}catch(er){toast(er.message,1)}}return}
 if(g('[data-cn]'))return formClube(0,'','');if(t=g('[data-ce]'))return formClube(+t.dataset.ce,t.dataset.n,t.dataset.sg);if(g('[data-jg]'))return formJog();
 if(g('[data-ap]'))return J({acao:'aviso_publicar',titulo:$('#at').value,texto:$('#ax').value});if(t=g('[data-ar]'))return J({acao:'aviso_remover',id:+t.dataset.ar});
 if(t=g('[data-mt]')){const on=!t.classList.contains('on');if(on&&!confirm('Ativar manutenção? Os jogadores serão bloqueados.'))return;return J({acao:'manutencao',ligar:on})}});
(async()=>{await header();shell();try{await load(1)}catch(e){$('#pn').innerHTML=`<div class="ad-box">${esc(e.message)}<br><br><a class="btn y" href="modos.php">Voltar</a></div>`;return}
 setInterval(()=>{if(!$('.ad-m')&&!['q','at','ax'].includes(document.activeElement.id))load(0).catch(()=>{})},20000)})();
</script>
<?php rodape();
