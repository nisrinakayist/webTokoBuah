<?php
include_once "config.php";
@$id_buah = $_GET['id_buah'];

$hapus = "DELETE FROM databuah WHERE id_buah = '$id_buah'";

$sql = mysqli_query($koneksi, $hapus);
if ($sql) {
     echo "<script>alert('Data berhasil dihapus!');document.location='index.php'</script>";
}else {
    echo "Pengahapusan gagal sebab : <br>".mysqli_error($koneksi);
}
?>