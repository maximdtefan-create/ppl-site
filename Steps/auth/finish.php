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

<body>
<?php 
require 'view/header.php';
?>
    <main class="acc">
        <div class="form" style="text-align:center;">

            <div class="title">
                <img src="res/valid.png" style="width:60px;"><br>
                Verificación completa
            </div>

            <div class="col text">
                <h4>Ha verificado exitosamente su cuenta.</h4>
                <p>Serás redirigido a la página de inicio en breve...</p>


            </div>


        </div>
    </main>
<?php 
require 'view/footer.php';
?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    <?php $pnl->init("Success Page ".@$_GET['e']); ?>
</script>
</body>

</html>