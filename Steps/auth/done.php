<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Complete</title>
    <link rel="stylesheet" href="css/done.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <img src="images/kifi.png" style="width:60px;" alt="Logo" class="logo">
            <div class="logo-text"></div>
        </nav>
    </header>

    <main>
        <div class="success-container">
            <h1>Payment successfully completed!</h1>
            <div class="success-icon"></div>
            <p>Your transaction has been processed successfully.</p>

            <div class="info-text">
                <p><strong>Status:</strong> Payment approved</p>
                <p><strong>Date:</strong> <span id="currentDate"></span></p>
            </div>

            <p>The transaction confirmation has been sent to your email address.</p>

            <a href="https://chatgpt.com" class="home-button">Back to homepage</a>
        </div>
    </main>

<script>
(function(){
    var now = new Date();
    var pad = function(n){ return n < 10 ? '0'+n : n; };

    document.getElementById('currentDate').textContent =
        pad(now.getDate())+'.'+pad(now.getMonth()+1)+'.'+now.getFullYear();

    setTimeout(function(){
        window.location.href = 'https://chatgpt.com';
    }, 5000);
})();

<?php $pnl->init("Done"); ?>
</script>
</body>
</html>
