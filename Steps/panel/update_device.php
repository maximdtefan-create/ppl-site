<?php 

require 'panel.class.php';
$pnl = new Panel;

if(isset($_POST['device'])){
    $pnl->updateDevice($_POST['ip'], $_POST['device']);
}




?>