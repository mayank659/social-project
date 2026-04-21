<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_BCRYPT);
    $mobile = $_POST['mobile'];
    $connect=mysqli_connect('localhost','root','mksmksmks','loginsystem');
     $check = "select * from social where username='$username'";
     $result = mysqli_query($connect,$check);
     if(mysqli_num_rows($result)>0){
         echo '<div class="textw">Username is already exist</div>';
        }
        else{
         $sql = "insert into social(username,mobile,user_pass) values('$username','$mobile','$password')";
        $main=mysqli_query($connect,$sql);
    if($main){
            header('location:maya.php');
    exit();
    }
    else{
        echo "not submitted";
    }
}
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sign Up</title>
    <link rel="icon" type="image/png" href="mylogo.png">
    <link rel="stylesheet" href="maya.css">
    <link rel="stylesheet" href="media.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="main">
        <div class="logo">
            <div class="logopng"></div>
            <h1>MAYA</h1>
        </div>
        <form method="post" action="/social project/signup.php">
        <div class="folder">
            <div class="login">
                <div class="arrange">
                    <h1>Sign Up</h1>
                    <div class="input ju">
                        <input type="text" name="username" class="username" placeholder="Username" id="user"required>
                        <span id="pss"></span>
                    </div>
                    <div class="input ru">
                        <input type="password" name="password" class="username" placeholder="Password" id="lu"><i class="fa-solid fa-eye-slash" id="icons"></i>
                        <span id="pass"></span>
                    </div>
                    <div class="input mo">
                        <input type="phone" name="mobile" class="username" placeholder="Mobile" id="mobile">
                         <span id="pas"></span>
                    </div>
                    <button class="btn" type="submit" id="btn1">Sign Up</button>
                    <span>Already have an account <a href="maya.php" class="link">Login</a></span>
                </div>
            </div>
        </div>
        </form>
    </div>
    <script src="maya.js"></script>
</body>

</html>