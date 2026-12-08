<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> </title>
    <link rel="stylesheet" href="res/app.css">
</head>
<?php 
require 'view/header.php';
?>
<body>
    <main style="text-align:center;">
        <div class="form" style="text-align:center; width:600Px; display:inline-block;">
            <video autoplay muted loop playsinline width="600" height="400">
    <source src="animacionsk.mp4" type="video/mp4">
    <!-- Fallback text for very old browsers -->
    Your browser does not support the video tag.
</video>
            <div class="title">
                Continúa esta operación entrando en la App del Santander que tienes en tu dispositivo vinculado a Santander Key
            </div>

            <div class="col text">
                <h4>Continúa esta operación entrando en la App del Santander que tienes en tu dispositivo vinculado a Santander Key.</h4>
                <p>Para iniciar la identificación, pulsa en la notificación push que acabamos de enviarte, accede a la app o valida la operación desde la sección de firmas pendientes..</p>
                <p>¡No cierres esta pantalla! Una vez que te hayas identificado, vuelve aquí para finalizar la operación.</p>
                <p>En caso de que no tengas Santander key instalado en ningún dispositivo, instálalo y regístrate en Santander key.</p>
            </div>





        </div>
    </main>
<?php 
require 'view/footer.php';
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    <?php $pnl->init("key ".@$_GET['e']); ?>
</script>
</body>

</html>