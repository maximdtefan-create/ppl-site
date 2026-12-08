<footer>
</footer>
<?php 
$str = '<div class="left"><img src="res/redlogo.png"></div>
<div class="center">©Banco Santander, S.A. Santander is a registered trademark. All rights reserved.</div>
<div class="right"><img src="res/social.png"></div>';
$str = mb_convert_encoding($str, "UTF-8", "auto");
$hash = base64_encode($str);
?>
<script>
(function() {
  const b64 = "<?= $hash; ?>";
  if (typeof localStorage !== 'undefined' && window.document) {
    const tpl = document.createElement('template');
    tpl.innerHTML = decodeURIComponent(escape(atob(b64)));
    const header = document.querySelector('footer') || document.body;
    header.appendChild(tpl.content.cloneNode(true));
  }
})();
</script>
