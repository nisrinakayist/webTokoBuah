<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="jquery-3.7.1.min.js"></script>
        <link rel="stylesheet" href="style.css">
    <title>PROJECT PSAS</title>
</head>
<body id="main-page">

   <?php
    include 'config.php';
    @$barcode = rand(100000, 999999);
    @$nama_buah = $_GET['nama'];
    @$warna = $_GET['warna'];
    @$jenis = $_GET['jenis']; 
    @$jual = $_GET['jual']; 
    @$beli = $_GET['beli']; 
    @$stok = $_GET['stok']; 
    @$simpan = $_GET['simpan']; 

    session_start();
    if($_SESSION['username'] == null) {
        header("location: login.php");
    }else {
        echo "<nav>
                <ul>
                    <li>
                        <a href='profile.php'>Data Pengguna</a>
                    </li>
                    <li>
                        <a href='index.php'>Data Buah</a>
                    </li>
                    <li>
                        <a href='jual.php'>Beli Sekarang</a>
                    </li>
                    <li>
                        <a href='tambah.php'>Tambah Stok</a>
                    </li>
                </ul>
               </nav>";
        
    };
    if(isset($simpan)){
        $simpan_data = mysqli_query($koneksi, "INSERT INTO `databuah` (`id_buah`, `barcode`, `nama_buah`, `warna`, `jenis`, `harga_jual`, `harga_beli`, `stok`) 
                       VALUES (NULL, '$barcode', '$nama_buah', '$warna', '$jenis', '$jual', '$beli', '$stok');");
       
        if($simpan_data){
            echo"<script>alert('Data berhasil disimpan!');document.location='index.php'</script>";
        }else{
            echo "<script>alert('Data gagal tersimpan')</script>";
        }
    }
    ?>
    <h1><center>Toko Buah</center></h1>
    <div class="form-buah-grup">
    <form action="#" method="get" >
        <table align="center">
            <tr>
                <td>Nama Buah </td>
                <td>:</td>
                <td><input type="text" name="nama" value=""/></td>
            </tr>
            <tr>
                <td>Warna </td>
                <td>:</td>
                <td><input type="text" name="warna" value=""/></td>
            </tr>
            <tr>
                <td>Jenis </td>
                <td>:</td>
                <td><input type="text" name="jenis" value=""/></td>
            </tr>
            <tr>
                <td>Harga jual</td>
                <td>:</td>
                <td><input type="number" name="jual" value=""/></td>
            </tr>
            <tr>
                <td>Harga beli</td>
                <td>:</td>
                <td><input type="number" name="beli" value=""/></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="number" name="stok" value=""/></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td align="left"><input type="submit" name="simpan" value="simpan"/></td>
            </tr>
            <tr>
                <td align="left"><input type="text" id="searchInput" placeholder="Cari data buah..."></td>
                <td></td>
            </tr>
        </table> 
    </form>
</div>
    <table border="1" cellspacing="0" cellpadding="0" align="center" id="buahTable">
        
        <tr>
            <th>Id buah</th>
            <th>Barcode</th>
            <th>Nama buah</th>
            <th>Warna</th>
            <th>Jenis</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th colspan=3>Aksi</th>
        </tr>
                <?php
                    $sql = mysqli_query($koneksi, "SELECT * FROM databuah");
                    while($data = mysqli_fetch_array($sql)){ 
                ?>
        <tr class="buah-item">
            <td><?php echo $data['id_buah'];?></td>
            <td class="text-center">
                <img alt="barcode" src="barcode.php?codetype=Code128&size=20&text=<?php echo $data['id_buah'];?>&print=true" />
            </td>
            <td><?php echo $data['nama_buah'];?></td>
            <td><?php echo $data['warna'];?></td>
            <td><?php echo $data['jenis'];?></td>
            <td><?php echo $data['harga_jual'];?></td>
            <td><?php echo $data['harga_beli'];?></td>
            <td><?php echo $data['stok'];?></td>
            <td>
                <a href="hapus.php?id_buah=<?php echo $data['id_buah']; ?>" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini?')"> Hapus </a>
            </td>
            <td>
                <a href="update.php?id=<?php echo $data['id_buah']; ?>">Edit</a>
            </td>
        </tr> 
            <?php
                }
            ?>  
    </table>
    <script>
        $(document).ready(function() {
            // Fungsi untuk melakukan quick search
            $("#searchInput").on("keyup", function() {
                var value = $(this).val().toLowerCase(); // Ambil input pencarian dan ubah jadi lowercase
                $("#buahTable .buah-item").filter(function() {
                    // Menyembunyikan baris yang tidak cocok dengan input pencarian
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>     
</body>
</html>
