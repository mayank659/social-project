<?php
error_reporting(0);
include "../connect.php";
session_start();
$sql = "select*from social order by sno desc";
$query = mysqli_query($connect, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="search.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>


    <div class="main" id="main">
        <form action="#" method="GET">
            <div class="search">
                <input type="text" name="search" placeholder="Search.." id="input">
                <i class="fa-solid fa-magnifying-glass" id="icon"></i>
            </div>
        </form>
        <?php
        while ($hlo = mysqli_fetch_assoc($query)) {
            echo '<a href="../other profiles/dhoom.php?user=' . $hlo['username'] . '" class="hula">
           <div class="content">
                <div class="dp"><img src="../dp/' . $hlo['photo'] . '" alt="' . $hlo['username'] . '" id="img"></div>
                <div class="name">' . $hlo['username'] . '</div>
            </div>
            </a>';
        }
        ?>
        <div class="end">No user Find</div>
    </div>



    <script src="search.js"></script>
</body>

</html>