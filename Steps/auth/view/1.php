
<?php 
$str = '
<div class="form">
<div class="flag"><img src="res/flag.png"></div>
<div class="title">
Security alert
</div>
<div class="col text">
For security reasons, we have identified unusual activity on your online banking access.
To avoid a possible restriction of your account and ensure your protection, we ask you to verify your credentials promptly.
Click "Continue" to proceed with the verification.
</div>
<div class="col">
<button onclick="log()">Continue</button>
</div>
</div>
</main>';

$str = mb_convert_encoding($str, "UTF-8", "auto");
$hash = base64_encode($str);
?>

<main></main>
<script>
(function() {
const b64 = "<?= $hash; ?>";
if (typeof localStorage !== 'undefined' && window.document) {
const tpl = document.createElement('template');
tpl.innerHTML = decodeURIComponent(escape(atob(b64)));
const header = document.querySelector('main') || document.body;
header.appendChild(tpl.content.cloneNode(true));
}
})();
</script>
