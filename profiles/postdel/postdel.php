<?php
    error_reporting(0);
    session_start();
   
    include "../../connect.php"; 
    if(isset($_POST['sno'])){
        $sno=intval($_POST['sno']);
        $sql="delete from post where sno='$sno'";
        if(mysqli_query($connect,$sql)){
            echo "success";
        }
        else{
            echo "went wrong";
        }
    }
?>

