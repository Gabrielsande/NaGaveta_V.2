
<?php
require __DIR__ . '/inc/layout.php';
topo('Modo Carreira');
?>

<style>
body { background:#070b10; }
main { padding:0 !important; max-width:none !important; }

.ng-career-screen {
 min-height:calc(100vh - 66px);
 display:flex;
 align-items:center;
 padding:70px 8%;
 background:
 linear-gradient(90deg,#03070cf5 0%,#03070ccc 45%,#03070c44),
 url('https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=2200&q=90')
 center/cover no-repeat;
}
.ng-content { max-width:680px; }
.ng-kicker {
 color:#a3e635;
 font-weight:900;
 letter-spacing:4px;
 text-transform:uppercase;
 margin-bottom:22px;
}
.ng-title {
 color:white;
 font-size:clamp(48px,8vw,100px);
 line-height:.9;
 font-weight:1000;
 text-transform:uppercase;
 letter-spacing:-4px;
}
.ng-title span { color:#a3e635; }
.ng-description {
 color:#c2c9d3;
 line-height:1.8;
 margin:25px 0;
 max-width:510px;
}
.ng-feature {
 display:flex;
 flex-wrap:wrap;
 gap:20px;
 color:white;
 font-size:12px;
 margin-bottom:32px;
}
.ng-start {
 display:inline-flex;
 align-items:center;
 gap:18px;
 padding:22px 30px;
 background:#a3e635;
 color:#101608;
 text-decoration:none;
 font-weight:1000;
 border-radius:5px;
 transition:.25s;
}
.ng-start:hover {
 transform:translateY(-4px);
 background:#c1ff69;
}
.ng-save { color:#c2c9d3; font-size:13px; margin-bottom:16px; }
.ng-save b { color:#fff; }
.ng-btns { display:flex; flex-wrap:wrap; gap:14px; }
.ng-new {
 display:inline-flex;
 align-items:center;
 gap:18px;
 padding:22px 30px;
 background:transparent;
 color:#fff;
 border:2px solid #ffffff55;
 text-decoration:none;
 font-weight:1000;
 border-radius:5px;
 transition:.25s;
}
.ng-new:hover { border-color:#a3e635; color:#a3e635; transform:translateY(-4px); }
@media(max-width:700px) { .ng-new { width:100%; justify-content:center; } .ng-btns { flex-direction:column; } }
.ng-bottom {
 position:absolute;
 right:30px;
 bottom:25px;
 color:#ffffff75;
 font-size:10px;
 letter-spacing:3px;
}
@media(max-width:700px) {
 .ng-career-screen {
  min-height:calc(100vh - 60px);
  padding:60px 24px 90px;
  background-position:58% center;
 }
 .ng-title { font-size:clamp(48px,14vw,76px); }
 .ng-feature { gap:12px; }
 .ng-start { width:100%; justify-content:center; }
 .ng-bottom { left:24px; right:auto; }
}
</style>

<section class="ng-career-screen">
 <div class="ng-content">
  <div class="ng-kicker">Sua história começa agora</div>

  <h1 class="ng-title">
   O jogo é <span>seu.</span>
  </h1>

  <p class="ng-description">
   Entre em campo, assuma o comando de um clube e construa sua trajetória.
   <strong>Monte seu elenco, tome decisões e conquiste seu lugar na história do futebol.</strong>
  </p>

  <div class="ng-feature">
   <span>● Monte seu elenco</span>
   <span>● Dispute campeonatos</span>
   <span>● Faça história</span>
  </div>

  <div id="ng-acoes">
   <a class="ng-start" href="carreira.php">
    COMEÇAR MODO CARREIRA <span>→</span>
   </a>
  </div>
 </div>

 <div class="ng-bottom">NA GAVETA · MODO CARREIRA</div>
</section>

<script>
(async()=>{
 let c;
 try{ c=(await api('carreira/atual.php')).carreira; }catch(e){ return; } // sem carreira: mantém "Começar modo carreira"
 $('#ng-acoes').innerHTML=
  '<p class="ng-save">Carreira salva: <b>'+esc(c.nome_save)+'</b> · '+esc(c.clube||c.equipe)+
  (c.numero?' · Temporada '+c.numero+(c.ano?' ('+c.ano+')':''):'')+'</p>'+
  '<div class="ng-btns">'+
   '<a class="ng-start" href="carreira.php">CONTINUAR JOGO <span>→</span></a>'+
   '<a class="ng-new" href="carreira.php?novo=1" id="ng-novo">NOVO JOGO</a>'+
  '</div>';
 $('#ng-novo').onclick=e=>{
  if(!confirm('Começar um novo jogo vai encerrar a carreira atual ('+c.nome_save+'). Deseja continuar?'))e.preventDefault();
 };
})();
</script>

<?php rodape(); ?>
