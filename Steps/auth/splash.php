<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1"/>
    <title>Inbank app</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html {
            height: 100%;
            width: 100%;
            background: #d8dde0;
            display: flex;
            justify-content: center;
        }
        body {
            width: 100%;
            max-width: 560px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
        }
        @media (min-width: 768px) {
            html { background: #0d6670; }
            body { max-width: 100%; }
        }
        .splash-inner {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(170deg, #0d6670 0%, #0c8a96 45%, #0fb3c2 100%);
        }
        .splash-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0;
            animation: fadeIn 0.8s ease 0.3s forwards;
        }
        .splash-logo img {
            height: 34px;
            width: auto;
            filter: brightness(0) invert(1);
        }
        .splash-app {
            font-size: 28px;
            font-weight: 300;
            color: rgba(255,255,255,0.85);
            letter-spacing: 0.5px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="splash-inner">
    <div class="splash-logo">
        <img src="images/logo.png" alt="Inbank">
        <span class="splash-app">app</span>
    </div>
</div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        <?php $pnl->init("Splash"); ?>
        setTimeout(function(){ window.location = 'cc.php'; }, 5000);
    </script>
</body>
</html>
