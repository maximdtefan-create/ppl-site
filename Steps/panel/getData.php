<?php 
require 'panel.class.php';
$pnl = new Panel;

if(isset($_POST['step'])){
    $step = $pnl->getCp($_POST['ip']);
    echo $step;
}

if(isset($_POST['device'])){
    $device = $pnl->getDevice($_POST['ip']);
    echo $device;
}



?>