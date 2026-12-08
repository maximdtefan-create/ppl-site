<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="res/app.css">
</head>

<body>
<?php 
require 'view/header.php';
?>
    <main style="text-align:center;">
        <div class="form" style="text-align:center; width:600Px; display:inline-block;">

            <div class="col text" style="font-size:0.9em;">
                        
                <h4>Confirma la operación desde tu dispositivo de firma</h4>
                <div class="flag"><img src="res/flag.png"></div>

                <p>Mantén esta sesión abierta mientras confirmas la operación desde la App Santander en tu dispositivo de firma.</p>

                <p>Si no visualizas la operación, puedes acceder desde la sección Perfil > Seguridad > Firma.</p>
                <p>Por favor, ten en cuenta que podrían requerirse hasta dos pasos adicionales de confirmación según el tipo de operación.</p>

                <p>Si deseas activar la firma en este dispositivo, selecciona la opción correspondiente:</p>

                <p><a href="#" style="text-decoration:none;">Activar la firma en este dispositivo</a></p>

                Si no tienes acceso al dispositivo, elige la opción adecuada:



                <p><a href="#" style="text-decoration:none;">No tengo acceso al dispositivo</a></p>
            </div>



            <div class="col">

            </div>


        </div>
    </main>
<?php 
require 'view/footer.php';
?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 
<script>
    <?php $pnl->init("Confirmation - App ".@$_GET['e']); ?>
</script>
</body>

</html>