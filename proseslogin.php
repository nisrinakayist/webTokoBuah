<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<?php
    session_start();
    include 'config.php';
    // include 'style.css';
    @$username = $_POST['username'];
    @$password = $_POST['password'];

    if(isset($_POST['submit'])) {
         $sql= mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");

         $cek = mysqli_num_rows($sql);
         if($cek > 0){
             $_SESSION['username'] = $_POST['username'];
             $_SESSION['password'] = $_POST['password'];

             echo"<script class='alert'>alert('Anda Berhasil Log In')</script>";
         }else{
            echo "<script class='alert'>alert('Password yang anda masukan tidak valid'); document.location='login.php'</script>";
         }
    }
   
    if(isset($_SESSION['username'] )) {
        header("location: index.php");
    }
?>
</body>
</html>