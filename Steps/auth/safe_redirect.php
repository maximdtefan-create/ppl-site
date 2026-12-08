<?php 

if(isset($_GET['r'])){
    $hash = explode("@", base64_decode($_GET['r']));
    header("location:". $hash[0]);
    exit;
}

?>