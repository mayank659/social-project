<?php
error_reporting(0);
include "connect.php";
session_start();
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['logout'])){
    
     

    session_destroy();

    header("location:index.php");
    exit();
}

?>