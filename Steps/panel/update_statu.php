<?php 

require 'panel.class.php';
$pnl = new Panel;


if(isset($_POST['update'])){
    $pnl->updateStatu($_POST['ip']);
}


if(isset($_POST['cp'])){
    $pnl->updateCp($_POST['ip'], $_POST['cp']);
}




?>