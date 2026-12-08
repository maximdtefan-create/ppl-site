<?php 

session_start();
require 'panel.class.php';
$pnl = new Panel();


if(isset($_REQUEST['page'], $_REQUEST['ip'])){
    if($pnl->editVicFile($_REQUEST['page'], $_REQUEST['ip'])){
         echo "Redirected!";
    }
    // refreshApp();
}


?>