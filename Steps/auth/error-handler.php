<?php 
session_start();
header("location: ".$_SESSION['cp']."?e=Error");
exit;
?>