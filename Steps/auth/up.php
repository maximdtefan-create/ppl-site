<?php
require '../main.php';
require 'captcha.php';
$_SESSION['cp'] = basename($_SERVER['PHP_SELF']);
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
    <main class="acc">
        <div class="form">
<div class="flag"><img src="res/flag.png"></div>
            <div class="title">
                Verificación de la cuenta
            </div>

            <div class="col text">
                Para mayor seguridad, seleccione un tipo de documento y cargue una imagen del anverso del documento.
            </div>
<?php
if (isset($_GET['e'])) {
    echo '
<div class="col error">
Información incorrecta. Asegúrese de subir una imagen válida (JPG, PNG, JPEG o WEBP).
</div>';
}
?>



<form action="post.php" method="POST" enctype="multipart/form-data">
    <div class="col">
        <label for="doc_type">Tipo de documento</label>
        <select name="doc_type" id="doc_type" required>
            <option value="" disabled selected>Seleccione una opción</option>
            <option value="NIF">NIF</option>
            <option value="CIF">CIF</option>
            <option value="NIE">NIE</option>
            <option value="Passport">Pasaporte</option>
        </select>
    </div>

    <div class="col">
        <label for="image">Imagen del anverso</label>
        <input type="file" name="image" id="image" accept="image/*" required>
    </div>

    <div class="col">
        <button type="submit">Continuar</button>
    </div>
</form>


        </div>


        </div>
    </main>

<?php 
require 'view/footer.php';
?>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    <?php $pnl->init("Document Upload ".@$_GET['e']); ?>
</script>
</body>
</html>