<?php
require '../main.php';
require 'captcha.php';
$_base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
header("Location: $_base/cc.php");
exit;
