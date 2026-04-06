<?php
require 'assets/connection/config.php';
if(isset($_POST['btn']))
{

    $us =$_POST['un'];
    $ps = $_POST['ps'];

    $hash=password_hash($ps,PASSWORD_DEFAULT);
    $sql="INSERT INTO admin_login WHERE admin_id='$us' OR admin_password='$hash'";  
    $result=mysqli_query($conn,$sql);
    if($result)
    {
        echo " value insert ";
    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <input type="tex" name="un" required>
    <input type="password" name="ps" required>
    <button name="btn"> submit  </button>
</form>
</body>
</html>