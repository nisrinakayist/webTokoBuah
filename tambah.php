<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
    include 'config.php';
    @$id_tambah = isset($_GET['id_tambah']) ? (int)$_GET['id_buah'] : 0;
    @$tanggal = date('Y-m-d');
    // echo $tanggal;
    @$id_buah = $_GET['id_buah'];
    @$stok = $_GET['stok'];
    @$simpan = $_GET['simpan'];

    if(isset($simpan)){
        
        $simpan_stok = mysqli_query($koneksi, "INSERT INTO `tb_tambah` (`id_tambah`, `tanggal`, `id_buah`, `stok`) 
                       VALUES (NULL, '$tanggal', '$id_buah', '$stok');");
       
        if($simpan_stok){
            echo"<script>alert('Stok berhasil ditambahkan');document.location='index.php'</script>";
        }else{
            echo "<script>alert('Stok gagal ditambahkan')</script>";
        }

    }
?>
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
    </ul>
</nav>
<div class="content">
<h2><center>MENAMBAHKAN STOK</center></h2>
<div class="form-buah-grup">
<form action="#" method="get" >
<table align="center">
    <tr>
        <td>Tanggal Membeli Stok</td>
        <td>:</td>
        <td><input type="date" name="tanggal" value=""></td>
    </tr>
    <tr>
        <td>ID Buah</td>
        <td>:</td>
        <td><input type="number" name="id_buah" value=""></td>
    </tr>
    <tr>
        <td>Jumlah Membeli Stok</td>
        <td>:</td>
        <td><input type="number" name="stok" value=""></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td><input type="submit" name="simpan" value="simpan"></td>
    </tr>
</table>
</form>
</div>
<table border="1" cellspacing="0" cellpadding="0" align="center" id="buahTable">
    <tr>
        <th>Id Beli</th>
        <th>Tanggal</th>
        <th>Id Buah</th>
        <th>Jumlah Membeli Stok</th>
    </tr>

        <?php
            $sql = mysqli_query($koneksi, "SELECT * FROM tb_tambah");
            while($data = mysqli_fetch_array($sql)){ 
        ?>
        <tr class="buah-item">
            <td><?php echo $data['id_tambah'];?></td>
            <td><?php echo $data['tanggal'];?></td>
            <td><?php echo $data['id_buah'];?></td>
            <td><?php echo $data['stok'];?></td>
        </tr>
        <?php
            }
        ?>    
</table>
</div> 
</body>
</html>