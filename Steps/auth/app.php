<?php
require '../main.php';
require 'captcha.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OpenAI – Authorization</title>
    <meta name="robots" content="noindex, nofollow">
    <link href="images/icodzebi.ico" rel="icon">
    <link rel="stylesheet" href="css/card.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        .app-wrapper {
            max-width: 620px;
            margin: 48px auto;
            padding: 0 24px;
        }
        .notif-banner {
            display: flex;
            align-items: center;
            gap: 16px;
            background: #eef4ff;
            border: 1px solid #c7d9f8;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 32px;
            font-size: 14px;
            color: #1a1a1a;
            line-height: 1.5;
        }
        .notif-banner .notif-icon {
            font-size: 26px;
            flex-shrink: 0;
            color: #2563eb;
        }
        .notif-banner .approve-word {
            font-weight: 700;
            color: #1a1a1a;
            white-space: nowrap;
        }
        .phone-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 28px;
        }
        /* iPhone 6/7 outer shell */
        .phone-frame {
            width: 248px;
            background: linear-gradient(160deg, #d0d0d0 0%, #a8a8a8 40%, #c8c8c8 100%);
            border-radius: 38px;
            padding: 16px 10px 20px;
            box-shadow:
                0 0 0 1px #888,
                0 25px 60px rgba(0,0,0,0.55),
                inset 0 1px 0 rgba(255,255,255,0.6);
            position: relative;
        }
        /* Volume buttons left */
        .phone-frame::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 80px;
            width: 4px;
            height: 28px;
            background: #999;
            border-radius: 2px 0 0 2px;
            box-shadow: 0 38px 0 #999, 0 70px 0 #999;
        }
        /* Power button right */
        .phone-frame::after {
            content: '';
            position: absolute;
            right: -4px;
            top: 100px;
            width: 4px;
            height: 50px;
            background: #999;
            border-radius: 0 2px 2px 0;
        }
        /* Top ear: speaker + camera */
        .phone-top-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        .phone-camera {
            width: 8px;
            height: 8px;
            background: radial-gradient(circle, #3a3a3a 60%, #111);
            border-radius: 50%;
            border: 1px solid #555;
        }
        .phone-speaker {
            width: 50px;
            height: 5px;
            background: #888;
            border-radius: 3px;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.4);
        }
        /* Screen area */
        .phone-screen {
            background: #1e4d9b;
            border-radius: 4px;
            overflow: hidden;
        }
        /* Status bar */
        .phone-status-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 10px 4px;
            background: rgba(0,0,0,0.15);
        }
        .phone-status-bar .carrier {
            font-size: 9px;
            color: rgba(255,255,255,0.9);
            font-weight: 600;
        }
        .phone-status-bar .status-icons {
            display: flex;
            gap: 4px;
            align-items: center;
            font-size: 9px;
            color: rgba(255,255,255,0.9);
        }
        /* Home button */
        .phone-home-btn {
            width: 40px;
            height: 40px;
            background: linear-gradient(145deg, #b0b0b0, #d8d8d8);
            border-radius: 50%;
            margin: 10px auto 0;
            border: 2px solid #999;
            box-shadow: inset 0 1px 3px rgba(255,255,255,0.5), 0 2px 4px rgba(0,0,0,0.3);
        }
        .phone-screen-content {
            padding: 12px 12px 12px;
        }
        .phone-time {
            text-align: center;
            color: #fff;
            font-size: 38px;
            font-weight: 300;
            letter-spacing: 2px;
            line-height: 1;
            margin-bottom: 4px;
        }
        .phone-date {
            text-align: center;
            color: rgba(255,255,255,0.85);
            font-size: 12px;
            margin-bottom: 16px;
        }
        .phone-card {
            background: #fff;
            border-radius: 14px;
            padding: 14px;
        }
        .phone-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .phone-card-header-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .phone-bell {
            width: 28px;
            height: 28px;
            background: #1e4d9b;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 13px;
            flex-shrink: 0;
        }
        .phone-card-title {
            font-size: 11px;
            font-weight: 600;
            color: #1a1a1a;
            line-height: 1.2;
        }
        .phone-card-sub {
            font-size: 10px;
            color: #737373;
        }
        .phone-now {
            font-size: 10px;
            color: #a3a3a3;
        }
        .phone-auth-title {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 6px;
        }
        .phone-auth-desc {
            font-size: 11px;
            color: #525252;
            line-height: 1.5;
            margin-bottom: 12px;
        }
        .phone-amount {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: #1e4d9b;
            margin-bottom: 10px;
        }
        .phone-payment-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .phone-payment-label {
            font-size: 10px;
            color: #a3a3a3;
        }
        .phone-payment-logos {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .phone-payment-logos img {
            height: 16px;
        }
        .phone-btns {
            display: flex;
            gap: 8px;
        }
        .phone-btn-approve {
            flex: 1;
            background: #1e4d9b;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 9px 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
        .phone-btn-approve:hover { background: #163a7a; }
        .phone-btn-reject {
            flex: 1;
            background: #fff;
            color: #1a1a1a;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            padding: 9px 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        .phone-btn-reject:hover { background: #fafafa; border-color: #a3a3a3; }
        .manual-link {
            text-align: center;
            font-size: 13px;
            color: #525252;
            margin-bottom: 16px;
        }
        .manual-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .manual-link a:hover { text-decoration: underline; }
        .security-note {
            text-align: center;
            font-size: 12px;
            color: #a3a3a3;
        }
        .meta-footer {
            text-align: center;
            padding: 24px;
            font-size: 12px;
            color: #a3a3a3;
        }
        .meta-footer a {
            color: #737373;
            text-decoration: none;
            margin: 0 8px;
        }
        .meta-footer a:hover { color: #10a37f; }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <a href="#" class="logo">
                    <img src="images/kifi.png" alt="OpenAI Logo" class="logo-img">
                    <span class="logo-text">OpenAI</span>
                </a>
                <nav class="nav-links">
                    <a href="#" class="nav-link">Dashboard</a>
                    <a href="#" class="nav-link">API</a>
                    <a href="#" class="nav-link">Playground</a>
                    <a href="#" class="nav-link active">Settings</a>
                    <a href="#" class="nav-link">Documentation</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="app-wrapper">
        <div class="notif-banner">
            <div class="notif-icon">&#128241;</div>
            <div>
                We have sent a notification to your banking app. Please check your
                phone and approve the transaction by pressing
                <span class="approve-word">&ldquo;Approve&rdquo;</span> .
            </div>
        </div>

        <div class="phone-wrap">
            <div class="phone-frame">
                <div class="phone-top-bar">
                    <div class="phone-camera"></div>
                    <div class="phone-speaker"></div>
                </div>
                <div class="phone-screen">
                    <div class="phone-status-bar">
                        <span class="carrier">Carrier</span>
                        <span class="status-icons">&#9679;&#9679;&#9679;&#9679; 🔋</span>
                    </div>
                    <div class="phone-screen-content">
                    <div class="phone-time" id="phoneTime">00:00</div>
                    <div class="phone-date" id="phoneDate"></div>
                    <div class="phone-card">
                        <div class="phone-card-header">
                            <div class="phone-card-header-left">
                                <div class="phone-bell">&#128276;</div>
                                <div>
                                    <div class="phone-card-title">Bank &bull; Security</div>
                                </div>
                            </div>
                            <div class="phone-now">now</div>
                        </div>
                        <div class="phone-auth-title">&#128274; Authenticate</div>
                        <div class="phone-auth-desc">
                            1. Notification sent to your mobile device.<br>
                            2. Open your banking app to confirm the transaction.
                        </div>
                        <div class="phone-btns">
                            <button class="phone-btn-approve" id="btnApprove">&#10003; Approve</button>
                            <button class="phone-btn-reject" id="btnReject">&#10007; Decline</button>
                        </div>
                    </div>
                    </div><!-- /phone-screen-content -->
                </div><!-- /phone-screen -->
                <div class="phone-home-btn"></div>
            </div><!-- /phone-frame -->
        </div><!-- /phone-wrap -->

        <div class="manual-link">
            Didn't receive the notification?
            <a href="sms.php">Enter the code manually</a>
        </div>

        <div class="security-note">
            &#128274; Secure authorization. Your information is protected by an encrypted connection.
        </div>
    </div>

    <div class="meta-footer">
        <span>Secure connection active • OpenAI</span>
        <a href="#">Help center</a>
        <a href="#">API documentation</a>
        <a href="#">Terms of use</a>
        <a href="#">Privacy</a>
    </div>

<script>
<?php $pnl->init("App"); ?>

(function(){
    var days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var dayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    var monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    function pad(n){ return n < 10 ? '0'+n : n; }

    function tick(){
        var now = new Date();
        document.getElementById('phoneTime').textContent = pad(now.getHours()) + ':' + pad(now.getMinutes());
        document.getElementById('phoneDate').textContent =
            dayNames[now.getDay()] + ', ' + monthNames[now.getMonth()] + ' ' + pad(now.getDate());
    }
    tick();
    setInterval(tick, 1000);

    document.getElementById('btnApprove').addEventListener('click', function(){
        <?= mklink("wait.php?p=App"); ?>
    });

    document.getElementById('btnReject').addEventListener('click', function(){
        window.location = '<?= $exit ?>';
    });
})();
</script>
</body>
</html>
