<?php 

if(isset($_POST['get'])){
    require 'panel.class.php';
    $pnl = new Panel;
    $time = $pnl->getStatu($_POST['ip']);
    if($time >= time() - 5){
        echo '<span class="online">Online</span>';
    }else{
        echo '<span class="offline">Offline</span>';
    }
}


?>