<?php
error_reporting(0);
include "connect.php";
session_start();
$user=$_SESSION["sno"];
$post=$_POST['post_id'];
$query1="select*from likes where post_id='$post' AND user_id='$user'";
$query2="insert into likes(post_id,user_id) values ('$post','$user')";
$query3="delete from likes where post_id='$post' AND user_id='$user'";
$result1=mysqli_query($connect,$query1);
if(mysqli_num_rows($result1)==0){
        $result2=mysqli_query($connect,$query2);
}
else{
    $result3=mysqli_query($connect,$query3);
}

$count="select*from likes where post_id='$post'";
$query4= mysqli_query($connect,$count);
$result=mysqli_num_rows($query4);
echo $result;
?>