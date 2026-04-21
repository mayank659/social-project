<?php
    error_reporting(0);
    session_start();
    include "../connect.php";
    $username=$_SESSION["username"];
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $file = time() . "_" . $_FILES['uploadph']['name'];
        $temp=$_FILES['uploadph']['tmp_name'];
        $type=$_FILES['uploadph']['type'];
        $folder="postphoto/".$file;
        $content=trim($_POST['text']);
        if(!empty($content) || !empty($file)){
            if(!empty($file)){
                    move_uploaded_file($temp,$folder);
            }
            if(strstr($type,"image/")){
                 $sql="insert into post(username, posttext,postphoto) values ('$username', '$content','$file')";
            $check=mysqli_query($connect,$sql);
            if($check){
                header("location:../profiles/profiles.php?v=2");
                exit();
            }
            else{
                echo "<div class='alert'>Something went wrong</div>";
                echo mysqli_error($connect);
            }
            }
            if(strstr($type,"video/")){
                      $sql="insert into post(username, posttext,photovideo) values ('$username', '$content','$file')";
            $check=mysqli_query($connect,$sql);
            if($check){
                header("location:../profiles/profiles.php?v=2");
                exit();
            }
            else{
                echo "<div class='alert'>Something went wrong</div>";
                echo mysqli_error($connect);
            }
            }
           
        }
        else{
            echo "<div class='alert'>Enter valid value</div>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="create.css">
</head>
<body>
    <form action="#" method="post" enctype="multipart/form-data">
        <div class="main">
           
        <div class="text">Create post</div> 
        <div class="image">
                <div class="imgtxt">Upload</div>
                <label for="uploadph" class="txt">Upload</label>
                <input type="file" name="uploadph" id="uploadph" accept="image/*,video/*"hidden>
            </div>
            <div class="mayaon"> <textarea name="text" id="text"></textarea></div>
       
        <input type="submit" value="Post" name="submit" class="post">
    </div>   
 </form>
    
</body>
</html>