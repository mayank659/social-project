<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="side.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
   <div class="loader" id="loader">
            <div class="logopng"></div>
            <h1>MAYA</h1>
        </div>
    <div class="contain">
        <div class="footer">
            
                <div class="homename">Maya</div>
            
            <ul>
                
                <div class="scroll">
                <li id="homemain"><i class="fa-solid fa-house class"></i><nav class="jokers">Home</nav></li>
                <li id="search"><i class="fa-solid fa-magnifying-glass class"></i><nav class="jokers">Search</nav></li>
                <li id="create"><i class="fa-solid fa-plus class"></i><nav class="jokers">Create</nav></li>
                <li id="profiles_1"><i class="fa-solid fa-circle-user class"></i><nav class="jokers">Profiles</nav></li>
                <li id="bars"><i class="fa-solid fa-bars class"></i><nav class="jokers">More</nav></li>
            </ul>
            </div>

            </footer>
         
            <iframe src="/social project/home main/home.php?v=2" width="77%" class="myframe" frameborder="0" height="100%" id="myframe"></iframe>
        </div>
            <div class="logout">
                <form action="../logout.php" method="post" id="form">
                      <input type="hidden" name="logout" value="1">
                    <div class="logot" name="logout">Log out</div>
                </form>
            </div>
        <script src="side.js"></script>
</body>

</html>