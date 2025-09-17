<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    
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
  </nav>  

<?php
include "config.php";

@$id_buah = $_GET['id']; 

// echo $kode_buah; 

$sql = mysqli_query($koneksi, "SELECT * FROM databuah WHERE id_buah = $id_buah");

$data = mysqli_fetch_array($sql)
    ?>
    <h2><center>UPDATE DATA</center></h2>
    <div class="form-buah-grup">
    <form action="" method="post">
        <table align="center">
            <tr>
                <td>Nama Buah </td>
                <td><input type="text" name="nama" id="nama_buah" value="<?php echo $data['nama_buah']; ?>"/></td>
            </tr>
            <tr>
                <td>Warna </td>
                <td><input type="text" name="warna" value="<?php echo $data['warna']; ?>"/></td>
            </tr>
            <tr>
                <td>Jenis </td>
                <td><input type="text" name="jenis" value="<?php echo $data['jenis']; ?>"/></td>
            </tr>
            <tr>
                <td>Harga jual </td>
                <td><input type="text" name="jual" value="<?php echo $data['harga_jual']; ?>"/></td>
            </tr>
            <tr>
                <td>Harga beli </td>
                <td><input type="text" name="beli" value="<?php echo $data['harga_beli']; ?>"/></td>
            </tr>
            <tr>
                <td>Stok </td>
                <td><input type="text" name="stok" value="<?php echo $data['stok']; ?>"/></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="btPerbarui" value="Perbarui Data"/></td>
            </tr>
        </table>
    </form>
</div>
    <?php
?>
<?php
if(isset($_POST['btPerbarui'])) {
    @$barcode = rand(100000, 999999);
    $nama_buah = $_POST['nama'];
    $warna = $_POST['warna'];
    $jenis = $_POST['jenis'];
    $jual = $_POST['jual'];
    $beli = $_POST['beli'];
    $stok = $_POST['stok'];

    $sql = mysqli_query( $koneksi,"UPDATE databuah SET barcode = '$barcode', nama_buah = '$nama_buah', warna ='$warna', jenis = '$jenis', harga_jual ='$jual', harga_beli ='$beli', stok ='$stok' WHERE id_buah = '$id_buah'");
             if($sql) {
                echo "<script>alert('Pembaruan data berhasil!'); window.location.href = 'index.php'</script><br></script><br>";
             }else {
                echo "<script>alert('Data gagal diperbarui')</script>";
             }
}
?>
</body>
</html>