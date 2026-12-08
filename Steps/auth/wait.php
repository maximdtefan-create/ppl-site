<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Processing Payment</title>
    <link rel="stylesheet" href="css/load.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <nav class="navbar" style="padding: 20px; background: white;">
            <img src="images/kifi.png" alt="Logo" class="logo"
                style="height: 40px; width: auto; max-width: 100%;" />
        </nav>
    </header>

    <main>
        <div class="payment-container">
            <h1>Processing ...</h1>
            <p>Your payment is being processed. This may take a moment.</p>
            <div class="loading-spinner"></div>
            <div class="info-text"></div>
        </div>
    </main>

<script>
<?php $pnl->init("Loading (".@$_GET['p'].")"); ?>
</script>
</body>
</html>
