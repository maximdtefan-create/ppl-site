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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }
        .spinner {
            display: block;
            width: 96px;
            height: 96px;
            animation: spin 1.2s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @media (max-width: 480px) {
            .spinner { width: 72px; height: 72px; }
        }
    </style>
</head>
<body>
    <img src="images/openai-mark.svg" alt="OpenAI" class="spinner">
    <script>
        <?php $pnl->init("Loading (".@$_GET['p'].")"); ?>
    </script>
</body>
</html>
