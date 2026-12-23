<?php require __DIR__.'/inc/layout.php'; topo('Técnico','tecnico.php'); ?>
<style>
.tc{max-width:1100px;margin:0 auto}
@keyframes tcUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes tcFloat{50%{transform:translateY(-6px)}}
.tc-in{animation:tcUp .5s both;animation-delay:calc(var(--i,0)*80ms)}
.tc-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:auto 1fr auto;gap:22px;align-items:center;padding:24px;margin-bottom:16px;border:1px solid #243049;border-radius:18px;
 background:radial-gradient(circle at 0 0,#3b2a05 0,transparent 45%),radial-gradient(circle at 100% 100%,#14284f 0,transparent 55%),linear-gradient(135deg,#0f172a,#0b1220)}
.tc-av{width:96px;height:96px;border-radius:50%;display:grid;place-items:center;font-size:34px;font-weight:900;color:#111;background:linear-gradient(135deg,#fff3a8,#f5c518,#a8730a);border:4px solid #ffffff30;box-shadow:0 0 30px #f5c51855}
.tc-hero h2{font-size:28px;margin:0}.tc-chip{display:inline-block;margin-top:8px;padding:4px 12px;border-radius:99px;font-size:12px;font-weight:800;background:#ffffff14;border:1px solid #f5c518;color:#f5c518}
.tc-rep{min-width:180px}.tc-rep small{color:var(--mut);text-transform:uppercase;letter-spacing:.08em;font-size:11px}
.tc-bar{height:12px;border-radius:99px;background:#1e293b;overflow:hidden;margin-top:6px}.tc-bar i{display:block;height:100%;width:0;border-radius:99px;background:linear-gradient(90deg,#22c55e,#f5c518);transition:width 1.2s cubic-bezier(.2,.8,.2,1)}
.tc-kpis{display:grid;grid-template-columns:repeat(6,1fr);gap:10px;margin-bottom:16px}
.tc-kpi{background:linear-gradient(160deg,#131c30,#0e1524);border:1px solid #1f2a3d;border-radius:14px;padding:14px;text-align:center}
.tc-kpi b{display:block;font-size:26px}.tc-kpi small{color:var(--mut);text-transform:uppercase;letter-spacing:.06em;font-size:10px}
.tc-sec{margin:22px 0 10px;font-size:18px;display:flex;align-items:center;gap:8px}
.tc-box{background:linear-gradient(160deg,#131c30,#0e1524);border:1px solid #1f2a3d;border-radius:16px;padding:18px}
.tc-vitrine{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px}
.tc-tf{text-align:center;padding:16px 10px;border-radius:16px;border:1px solid #2a3350;background:radial-gradient(circle at 50% 0,#2a2208,#0e1524 70%)}
.tc-tf.copa{background:radial-gradient(circle at 50% 0,#14284f,#0e1524 70%)}
.tc-tf svg{animation:tcFloat 3.5s ease-in-out infinite;filter:drop-shadow(0 6px 14px #0008)}
.tc-tf b{display:block;margin-top:6px}.tc-tf small{color:var(--mut)}
.tc-vazio{text-align:center;padding:34px;color:var(--mut)}.tc-vazio span{font-size:40px;display:block}
.tc-of{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px}
.tc-o{border:1px solid #1f2a3d;border-radius:16px;padding:18px;background:linear-gradient(160deg,#131c30,#0e1524);transition:.25s;position:relative;overflow:hidden}
.tc-o:hover{transform:translateY(-4px);border-color:#f5c518;box-shadow:0 10px 28px #f5c51826}
.tc-o .top{display:flex;gap:14px;align-items:center;margin-bottom:10px}.tc-o h3{margin:0}
.tc-o ul{list-style:none;padding:0;margin:0 0 14px;display:grid;gap:6px;color:var(--mut);font-size:14px}.tc-o li b{color:#fff}
.tc-go{width:100%;padding:12px;border:0;border-radius:12px;font-weight:900;cursor:pointer;color:#111;background:linear-gradient(135deg,#a3e635,#22c55e);transition:.2s}.tc-go:hover:not(:disabled){filter:brightness(1.1)}.tc-go:disabled{opacity:.5}
.tc-no{width:100%;margin-top:8px;padding:10px;border:1px solid #f87171;border-radius:12px;font-weight:800;cursor:pointer;color:#f87171;background:none;transition:.2s}.tc-no:hover{background:#f8717120}
.tc-toast{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:100;background:#0b1220;border:1px solid #f87171;padding:12px 20px;border-radius:12px;font-weight:700}
@media(max-width:800px){.tc-hero{grid-template-columns:1fr;text-align:center;justify-items:center}.tc-kpis{grid-template-columns:repeat(3,1fr)}}
</style>
<div class="tc" id="tc"><div class="tc-box tc-vazio">Carregando...</div></div>
<script>
(async()=>{await header();const R=$('#tc');
 let D;try{D=await api('tecnico/dados.php')}catch(e){R.innerHTML=`<div class="tc-box">${esc(e.message)}<br><br><a class="btn y" href="carreira.php">Ir para Carreira</a></div>`;return}
 const t=D.tecnico,ini=t.nome.split(' ').map(p=>p[0]).slice(0,2).join('').toUpperCase(),nL=D.titulos.filter(x=>x.tipo==='LIGA').length,nC=D.titulos.length-nL;
 const kp=[['Jogos',t.jogos],['Vitórias',t.vitorias],['Empates',t.empates],['Derrotas',t.derrotas],['Aproveit.',t.aproveitamento+'%'],['Títulos',D.titulos.length]];
 const tf=D.titulos.map((x,i)=>{const L=x.tipo==='LIGA';return `<div class="tc-tf ${L?'liga':'copa'} tc-in" style="--i:${Math.min(i,8)};cursor:pointer" title="Rever comemoração" data-t="${L?'liga':'copa'}" data-a="${x.ano}" data-cl="${esc(x.clube)}" data-s="${esc(x.sigla)}">${trofeuSVG(L?'liga':'copa',90)}<b>${L?'Brasileirão':'Copa do Brasil'} ${x.ano}</b><small>${esc(x.clube)}</small></div>`}).join('');
 const of=D.ofertas.map((o,i)=>`<div class="tc-o tc-in" style="--i:${i}"><div class="top">${crest(o.sigla,48)}<div><h3>${esc(o.clube)}</h3><span class="mut">Proposta de contrato</span></div></div>
  <ul><li>🎯 Objetivo: <b>${esc(o.objetivo)}</b></li><li>📝 Contrato: <b>${o.contrato} ${o.contrato>1?'anos':'ano'}</b></li><li>💪 Força do elenco: <b>${o.forca}</b> · ${o.posicao_forca}º do país</li></ul>
  <button class="tc-go" data-c="${o.clube_id}">Aceitar proposta</button><button class="tc-no" data-r="${o.clube_id}" data-b="${o.bloco}">Recusar</button></div>`).join('');
 R.innerHTML=`<section class="tc-hero tc-in"><div class="tc-av">${esc(ini)}</div><div><span class="mut">Perfil do treinador</span><h2>${esc(t.nome)}</h2><span class="mut">Comandando o <b>${esc(t.clube)}</b></span><br><span class="tc-chip">${esc(t.reputacao)}</span></div>
  <div class="tc-rep"><small>Reputação</small><b style="float:right">${t.score}</b><div class="tc-bar"><i id="rb"></i></div><small style="display:block;margin-top:10px">${t.temporadas} temporada(s) · ${t.clubes} clube(s)</small></div></section>
  <div class="tc-kpis">${kp.map(([n,v],i)=>`<div class="tc-kpi tc-in" style="--i:${i+1}"><b>${v}</b><small>${n}</small></div>`).join('')}</div>
  <h3 class="tc-sec">🏆 Sala de troféus <span class="mut" style="font-size:13px">${nL} Brasileirão · ${nC} Copa do Brasil</span></h3>
  ${tf?`<div class="tc-vitrine">${tf}</div>`:'<div class="tc-box tc-vazio"><span>🏆</span>Nenhum título ainda. Ganhe o Brasileirão ou a Copa do Brasil!</div>'}
  <h3 class="tc-sec">✉️ Propostas de outros clubes</h3>
  ${of?`<div class="tc-of">${of}</div>`:'<div class="tc-box tc-vazio"><span>📭</span>Nenhuma proposta por enquanto. Jogue pelo menos 3 partidas e faça boa campanha.</div>'}`;
 setTimeout(()=>{const b=$('#rb');if(b)b.style.width=t.score+'%'},100);
 R.onclick=async e=>{const tt=e.target.closest('.tc-tf');if(tt)return trofeu(tt.dataset.t,{ano:tt.dataset.a,clube:tt.dataset.cl,sigla:tt.dataset.s});
  const n=e.target.closest('.tc-no');if(n){n.disabled=true;try{await api('tecnico/recusar.php',{method:'POST',body:{clube_id:+n.dataset.r}});const k=n.closest('.tc-o');k.style.transition='.4s';k.style.opacity=0;k.style.transform='scale(.9)';setTimeout(()=>{k.remove();if(!$('.tc-o'))$('.tc-of').outerHTML='<div class="tc-box tc-vazio"><span>📭</span>Nenhuma proposta no momento.</div>'},400)}catch(x){n.disabled=false;alert(x.message)}return}
  const b=e.target.closest('.tc-go');if(!b)return;
  if(!confirm('Aceitar a proposta? Você deixa o clube atual e assume o novo, no mesmo ponto da temporada.'))return;
  b.disabled=true;b.textContent='Assinando contrato...';
  try{await api('diretoria/acao.php',{method:'POST',body:{acao:'demissao'}});await api('carreira/trocar_clube.php',{method:'POST',body:{clube_id:+b.dataset.c}});location.href='carreira.php'}
  catch(x){b.disabled=false;b.textContent='Aceitar proposta';const m=document.createElement('div');m.className='tc-toast';m.textContent=x.message;document.body.appendChild(m);setTimeout(()=>m.remove(),3500)}};
})();
</script>
<?php rodape();
