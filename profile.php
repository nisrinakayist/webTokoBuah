<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
</head>
<body id="profile-page">

    <nav>
        <ul>
            <li>
                <a href="profile.php" class="profil">Data Pengguna</a>
            </li>
            <li>
                <a href="index.php" class="data">Data Buah</a>
            </li>
            <li>
                <a href="jual.php" class="data">Beli Sekarang</a>
            </li>
            <li>
                <a href="tambah.php" class="data">Tambah Stok</a>
            </li>
            <li>
                <a href="logout.php" class="profil">Log Out</a>
            </li>
        </ul>
    </nav>
    <?php
    include 'config.php';

    // @$username= $_GET['username'];
    // echo $username;
    
?>
    <h1><center>Data Pengguna</center></h1>
    <form action="" method="post">
        <table border="1" cellspacing="0" cellpadding="0" align="center">
            <tr>
                <th>Username</th>
                <th>Password</th>
            </tr>
                <?php
                    $sql = mysqli_query($koneksi, "SELECT * FROM user");
                    while($user = mysqli_fetch_array($sql)){
                ?>
            <tr>
                <td><?php echo $user['username'];?></td>
                <td><?php echo $user['password'];?></td>
            </tr>
            <?php
                }
            ?>
        </table>
    </form>


    
</body>
</html>