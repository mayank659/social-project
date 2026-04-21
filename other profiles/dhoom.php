<?php

session_start();
include "../connect.php";
$username = $_SESSION["username"];


if (!isset($_GET['user'])) {
    echo "done";
}
$user = $_GET['user'];
$sql = "select * from social where username='$user'";
$use = mysqli_query($connect, $sql);
$fetch = mysqli_fetch_assoc($use);

$sql9 = "select * from post where username='$user' order by clock desc";
$query = mysqli_query($connect, $sql9);



$sql22 = "select * from post where username='$user' order by clock desc";
$query22 = mysqli_query($connect, $sql22);
$store = mysqli_num_rows($query22);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dhoom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php
    if ($username == $fetch['username']) {
        echo '<div class="welcome">
        Welcome
        <span class="user">
            
             ' . $fetch['username'] . '
            
        </span>
    </div>';
    }
    ?>
    <!--  welcome print end -->

    <div class="main">
        <!-- profiles detail -->
        <div class="head">
            <div class="img" id="img">

                <?php
                echo '<img src="../dp/' . $fetch['photo'] . '" alt="mayank234y" class="image" id="image">';

                ?>



            </div>
            <div class="detail">
                <div class="prodetail">
                    <div class="prodetailtext">
                        <?php
                        echo $fetch['username'];

                        ?>
                    </div>
                    <?php
                    if ($username == $fetch['username']) {
                        echo '<div>
                        <a href="/social project/profiles/edit/edit.php?v=2"><button class="edit">Edit profile</button></a>
                     <button class="edit">View archive</button>
                     <i class="fa-solid fa-gear"></i>
                     </div>
                     ';
                    } else {
                        echo '<div>
                        <a href="#"><button class="follow">Follow</button></a>
                        </div> ';
                    }
                    ?>
                </div>
                <div class="prodetails">
                    <div class="post"><span class="postno num"><?php echo $store; ?></span> posts</div>
                    <div class="followers"><span class="followerno num">0</span> followers</div>
                    <div class="following"><span class="followingno num">0</span> following</div>
                </div>
            </div>
        </div>
        <!-- profiles detail end -->
        <!-- highlight -->
        <div class="highlight">
            <div class="high"><img
                    src="data:image/png;base64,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"
                    alt="plus" class="meeka"></div>
        </div>
        <!-- highlight end -->
        <!-- post icon -->
        <div class="postico"><img
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAYAAACqaXHeAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAkElEQVR4nO3QwQnAMAwEweu/aaWCEBxkY8Es3FMIJpEkSZK+qmFrr4YNQHc1bNsBdt2d+rMcgAAIgAAIgAAIgOy7A5AhAHX5AHRXwwagu/r5YPXu1J/lAARAAARAAARAAOT+Aeiuhg1Ad/XzwerdqT/LAQiAAAiAAAiAAMi+OwAZAlCXD0B3NWwAJEmSpLz2AGcPe73p5dYhAAAAAElFTkSuQmCC"
                alt="table-1" class="meeka">
            <div class="line"></div>
        </div>
        <!-- post icon end -->
        <!--  posts start -->
        <?php
        if (mysqli_num_rows($query) > 0) {
            while ($fetchpost = mysqli_fetch_assoc($query)) {
                echo '<div class="post2" data-id="' . $fetchpost['sno'] . '">
            <div class="post3"> 
                <div class="posth">
                    <div class="sec">
                  <a href="#" class="rd">
                        
                <img src="../dp/' . $fetch['photo'] . '" alt="' . $fetch['username'] . '" class="postdp" id="postdp">
                        <div class="username"> ' . $fetch['username'] . ' 
                </div>
               </a>
                </div>';
                if ($username == $fetch['username']) {
                    echo '<img width="50" height="50" src="https://img.icons8.com/bubbles/50/trash.png" alt="trash" class="threedot" id="threedot"/>';
                }
                echo '</div>';
                if (!empty('' . $fetchpost['postphoto'] . '')) {
                    echo '<div class="postph">
                <img src="../create/postphoto/' . $fetchpost['postphoto'] . '" id="postph1" class="postph1">
                </div>';
                }

                if (!empty('' . $fetchpost['photovideo'] . '')) {
                    echo '<div class="postph">
                    <video height="500" id="vid" autoplay muted loop playsinline>
                    <source src="../create/postphoto/' . $fetchpost['photovideo'] . '" type="video/mp4">
                    </video>
                    </div>
    
                    ';
                }

                if (!empty('' . $fetchpost['posttext'] . '')) {
                    echo '<div class="postb">
                  ' . $fetchpost['posttext'] . '
                </div>';
                }
                echo '<div class="likenav">';
                $count = 'select*from likes where post_id=' . $fetchpost["sno"] . '';
                $liking = mysqli_query($connect, 'select*from likes where user_id=' . $_SESSION["sno"] . ' AND post_id=' . $fetchpost["sno"] . '');
                $no = mysqli_num_rows($liking);
                $query4 = mysqli_query($connect, $count);
                $result = mysqli_num_rows($query4);
                if ($no == 0) {
                    echo '<img width="50" height="50" src="like.svg" alt="like" class="cursor" onclick="like(this)" data="' . $fetchpost['sno'] . '"/><span id="count' . $fetchpost['sno'] . '">';
                } else {
                    echo '<img width="50" height="50" src="unlike.svg" alt="like" class="cursor" onclick="like(this)" data="' . $fetchpost['sno'] . '"/><span id="count' . $fetchpost['sno'] . '">';
                }
                echo '' . $result . ' </span>';
                echo '<img width="50" height="50" src="https://img.icons8.com/ios/50/chat-message--v1.png" alt="chat-message--v1"class="cursor"/>
                    <img width="48" height="48" src="https://img.icons8.com/color/48/share-3.png" alt="share-3"class="cursor"/>
                     <img width="48" height="48" src="https://img.icons8.com/external-tanah-basah-basic-outline-tanah-basah/48/external-sound-video-and-movie-tanah-basah-basic-outline-tanah-basah.png" alt="no-audio--v1" class="cursor" id="maya"/>
                </div>
                <div class="posttime">' . $fetchpost['clock'] . '</div>
            </div>
        </div>';
            }
        } else {
            echo '<div class="posts">
                <svg width="200px" height="200px" viewBox="0 0 1024 1024" class="icon"  version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M569.2 616.7m-168.1 0a168.1 168.1 0 1 0 336.2 0 168.1 168.1 0 1 0-336.2 0Z" fill="#FFB89A" /><path d="M522.7 765.1c-112.6 0-204.2-91.6-204.2-204.2s91.6-204.2 204.2-204.2c39.3 0 77.5 11.2 110.5 32.4 32 20.6 57.6 49.7 74 84 7.1 15 0.8 32.9-14.2 40-15 7.1-32.9 0.8-40-14.2-11.6-24.3-29.7-44.8-52.3-59.4-23.2-15-50.2-22.9-78-22.9-79.5 0-144.2 64.7-144.2 144.2S443.2 705 522.7 705c19.6 0 38.6-3.8 56.4-11.4 15.2-6.5 32.9 0.6 39.3 15.9 6.5 15.2-0.6 32.9-15.9 39.3-25.2 10.8-52.1 16.3-79.8 16.3z" fill="#33CC99" /><path d="M686.7 659.6c-3.4 0-6.8-0.6-10.1-1.8-15.6-5.6-23.7-22.8-18.1-38.4 3.9-10.8 6.4-22.1 7.6-33.5 1.7-16.5 16.5-28.5 32.9-26.7 16.5 1.7 28.4 16.5 26.7 32.9-1.7 16.2-5.3 32.2-10.8 47.5-4.3 12.3-15.8 20-28.2 20z" fill="#33CC99" /><path d="M801.3 386m-31.3 0a31.3 31.3 0 1 0 62.6 0 31.3 31.3 0 1 0-62.6 0Z" fill="#33CC99" /><path d="M821.1 240.6h-60.8v-0.4c-1.7 0.3-3.5 0.4-5.2 0.4-23.1 0-41.9-24.6-41.9-55 0-3.5 0.3-7 0.7-10.3v-5.9c0-39.6-32.4-72-72-72H386.3c-39.6 0-72 32.4-72 72v8c0.3 2.7 0.5 5.4 0.5 8.2 0 30.4-22.8 55-45.9 55-0.7 0-1.5 0-2.2-0.1v0.1h-12.4v-55.8c0-16.6-13.4-30-30-30s-30 13.4-30 30V241C122 246.5 64.6 307.3 64.6 381v403.2c0 77.2 63.2 140.4 140.4 140.4h616.3c77.2 0 140.4-63.2 140.4-140.4V381c-0.2-77.2-63.4-140.4-140.6-140.4z m80.4 543.5c0 21.3-8.4 41.5-23.7 56.7-15.3 15.3-35.4 23.7-56.7 23.7H204.9c-21.3 0-41.5-8.4-56.7-23.7-15.3-15.3-23.7-35.4-23.7-56.7V381c0-21.3 8.4-41.5 23.7-56.7 15.3-15.3 35.4-23.7 56.7-23.7 0 0 37 0.3 63.9 0s61.8-20 61.8-20c7.2-5.5 13.8-12.1 19.5-19.7 15.8-20.8 24.6-47.5 24.6-75.2 0-3.7-0.2-7.4-0.5-11.1v-5.1c0-6.5 5.5-12 12-12h255.6c6.5 0 12 5.5 12 12v2.3c-0.5 4.6-0.7 9.3-0.7 13.9 0 27.7 8.7 54.5 24.6 75.2 6.6 8.6 14.2 16 22.6 22 0 0 26.7 17.8 60 17.8h60.8c21.3 0 41.5 8.4 56.7 23.7 15.3 15.3 23.7 35.4 23.7 56.7v403z" fill="#45484C" /></svg>
                <div class="nopost">There is a no posts</div>
            </div>';
        }
        ?>

        <!-- posts end -->
        <!--  post edit -->
        <div class="postdel" id="postd">
            <div class="postdel1">
                <div class="postdel2">Are you sure ?</div>
                <div class="del" id="delpos">Delete</div>
                <div class="cancel" id="cancel">Cancel</div>
            </div>
        </div>
        <!--    <a href="postdel.php?id='.$hlo['sno'].'"></a> -->
        <!-- post edit end -->
        <!-- welcome print -->
    </div>
    <script src="dhoom.js"></script>
</body>

</html>