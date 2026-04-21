<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    $username = $_POST['username'];
    $password = $_POST['password'];
    $connect = mysqli_connect('localhost', 'root', 'mksmksmks', 'loginsystem');
    $sql = "select * from social where username='$username'";
    $result = mysqli_query($connect, $sql);
    $fetch = mysqli_fetch_assoc($result);

    if ($fetch && password_verify($password, $fetch["user_pass"])) {
        $_SESSION["username"] = $fetch["username"];
        $_SESSION["sno"]=$fetch["sno"];
        header("location:/social project/welcome/welcome.php");
        exit();
    }
    echo '<div class="textw">Enter valid details</div>';
}




?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAYA</title>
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
        <form method="post">
        <div class="folder">
            <div class="login">
                <div class="arrange">
                    <h1>Login</h1>
                    <div class="input">
                        <input type="text" name="username" class="username" placeholder="Username">
                    </div>
                    <div class="input ru">
                        <input type="password" name="password" class="username" placeholder="Password" id="lo"><i class="fa-solid fa-eye-slash" id="ico"></i>
                    </div>
                    <button class="btn">Login</button>
                    <span>Don't have an account <a href="signup.php" class="link">Sign Up</a></span>
                </div>
            </div>
        </div>
        </form>
    </div>
    <script src="maya.js"></script>
   <script src="log.js"></script>
</body>

</html>