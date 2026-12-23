<?php
function topo(string $titulo, string $ativo = '', bool $publico = false): void {
    $links = ['carreira.php'=>'Carreira','elenco.php'=>'Elenco','mercado.php'=>'Mercado','classificacao.php'=>'Ranking','partidas.php'=>'Partidas','diretoria.php'=>'Diretoria','tecnico.php'=>'Técnico'];
  echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.htmlspecialchars($titulo).' · Na Gaveta</title><link rel="stylesheet" href="assets/style.css?v='.filemtime(__DIR__.'/../assets/style.css').'"><script src="assets/app.js?v='.filemtime(__DIR__.'/../assets/app.js').'"></script></head><body'.($publico?' data-auth="public"':'').'>';
  if ($publico) return;
  echo '<header class="top"><a class="logo" href="modos.php">NA GAVETA</a><nav class="nav">';
  foreach ($links as $u=>$n) echo '<a href="'.$u.'"'.($ativo===$u?' class="on"':'').'>'.$n.'</a>';
  echo '</nav><div class="row"><span class="pill" id="temp" style="display:none"></span><span class="pill"><i class="coin"></i><span id="saldo">R$ 0,00</span></span><a href="#" onclick="sair();return false" class="av" id="av" title="Sair">GS</a></div></header><main><div id="main-msg"></div>';
}
function rodape(): void { echo '</main></body></html>'; }
