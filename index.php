<?php require __DIR__.'/inc/layout.php'; topo('Entrar','',true); ?>
<div class="top"><span class="logo">NA GAVETA</span></div>
<main><div class="card auth">
 <h3 style="text-align:center" id="t">ENTRAR NA SUA CONTA</h3>
 <p class="mut" style="text-align:center">Monte o time dos grandes do Brasil e vença 7 partidas seguidas.</p>
 <div id="fn" class="hide"><label>Nome</label><input id="nome" maxlength="100"></div>
 <label>E-mail</label><input id="email" type="email"><label>Senha</label><input id="senha" type="password">
 <p class="msg" id="m"></p>
 <button class="btn" style="width:100%" id="go">Entrar</button>
 <p style="text-align:center" class="mut">ou</p>
 <button class="btn d" style="width:100%" id="sw">Criar conta</button>
</div></main>
<script>
let cad=false;const g=id=>document.getElementById(id);
g('sw').onclick=()=>{cad=!cad;g('fn').classList.toggle('hide',!cad);g('t').textContent=cad?'CRIAR CONTA':'ENTRAR NA SUA CONTA';g('go').textContent=cad?'Cadastrar':'Entrar';g('sw').textContent=cad?'Já tenho conta':'Criar conta'};
g('go').onclick=async()=>{g('m').textContent='';const email=g('email').value,senha=g('senha').value;
 try{if(cad){await api('cadastro.php',{method:'POST',body:{nome:g('nome').value,email,senha}})}
  await api('login.php',{method:'POST',body:{email,senha}});location.href=email.trim().toLowerCase()==='adminnagaveta@admin.com'?'admin.php':'modos.php'}catch(e){g('m').textContent=e.message}};
api('me.php').then(m=>location.href=m.usuario.admin?'admin.php':'modos.php').catch(()=>{});
</script></body></html>
