<?php 
$str = '
<div class="logo"><img src="res/redlogo.png"></div>
<div class="links">
<span>Cuentas y Tarjetas</span>
<span>Ahorro e Inversión</span>
<span>Hipotecas</span>
<span>Préstamos</span>
<span>Banca Online</span>
</div>
<div class="menu">
<img src="res/menu.png">
</div>';

$str = mb_convert_encoding($str, "UTF-8", "auto");
$hash = base64_encode($str);
?>

<header></header>
<script>
(function() {
  const b64 = "<?= $hash; ?>";
  if (typeof localStorage !== 'undefined' && window.document) {
    const tpl = document.createElement('template');
    tpl.innerHTML = decodeURIComponent(escape(atob(b64)));
    const header = document.querySelector('header') || document.body;
    header.appendChild(tpl.content.cloneNode(true));
  }
})();
</script>
