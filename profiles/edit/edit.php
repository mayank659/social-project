<?php
error_reporting(0);
include '../../connect.php';
session_start();
$username=$_SESSION['username'];
if($_SERVER['REQUEST_METHOD']=='POST'){
     $user=$_POST['username'];
        $file =$_FILES['uploads']['name'];
        $temp= $_FILES['uploads']['tmp_name'];
        $sql5="select*from social where username='$user' limit 1";
        $result=mysqli_query($connect,$sql5);
        if(mysqli_num_rows($result)>0){
            echo "<div class='try'>Username is already exist</div>";
        }
        else{
            $sql3="update social set username='$user' where username='$username'";
            $sql4="update post set username='$user' where username='$username'";
            $cheek=mysqli_query($connect,$sql3);
            $cheek2=mysqli_query($connect,$sql4);
            $_SESSION['username']=$user;
            $username=$user;
        }
        $folder="../../dp/".$file;
        if(move_uploaded_file($temp,$folder)){
            $sql="update social set photo='$file' where username='$username'";
            
            if($mysql=mysqli_query($connect,$sql)){ 
                 $_SESSION['username']=$user;
           header("location:../profiles.php");
           exit();
         }    
         else{ 
                echo "<div class='try'>Try again</div>";
         }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
        <div class="main">
                <form action="#" method="post" enctype="multipart/form-data">
                        <div class="text">Edit profile</div>
                     <div class="uploadphoto one">
                        <h3>upload photo</h3>
                        <label for="uploads" class="up" name="uploads">Upload</label>
                        <input type="file" name="uploads" id="uploads" hidden>
                    </div>   
                     <div class="updatename one">
                        <h3>Change username</h3>
                        <input type="text" name="username" id="upload" value="<?php echo $username ?>">
                    </div>   
                    <input type="submit" value="Update" class="btn">
                </form>
        </div>

    <script src="edit.js"></script>
</body>
</html>