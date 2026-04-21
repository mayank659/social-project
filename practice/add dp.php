<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="post" enctype="multipart/form-data">
        <input type="file" name="fileupload" id="file">
        <br><br>
        <input type="submit" name="photo" value="submit">
    </form>
</body>
</html>
<?php
error_reporting(0);
$file =$_FILES['fileupload']['name'];
$temp= $_FILES['fileupload']['tmp_name'];
$folder="../dp/".$file;
move_uploaded_file($temp,$folder)
?>




