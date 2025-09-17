<?php
include 'config.php';
$query = mysqli_query($koneksi, "
    SELECT 
        tb_transaksi.id_transaksi,
        tb_transaksi.tanggal,
        tb_transaksi.id_buah,
        databuah.nama_buah,
        databuah.harga_jual,
        tb_transaksi.jumlah,
        tb_transaksi.total_bayar,
        (tb_transaksi.jumlah * databuah.harga_jual) AS total
    FROM tb_transaksi
    JOIN databuah ON tb_transaksi.id_buah = databuah.id_buah
WHERE tb_transaksi.id_transaksi = '$_GET[id]'");  

 $data = mysqli_fetch_array($query);
 $id_transaksi = $data['id_transaksi'];
 $tanggal = $data['tanggal'];
 $id_buah = $data['id_buah'];
 $nama = $data['nama_buah'];
 $harga = $data['harga_jual'];
 $jumlah = $data['jumlah'];
 $bayar = $data['total_bayar'];
 $total = $data['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="struk-container">
    <br>
    <br>
    <table width="500" border="0" cellpadding="1" cellspacing="0" align="center">
        <div class="alamat">
        <tr>
            <th>TOKO BUAH <br>
                Jalan Otto Iskandardinata kp. Tanjung, <br> 
                RT.003/RW.013, Pasawahan, Kec. Tarogong Kaler, <br>
                Kabupaten Garut, Jawa Barat 44151
            </th>
        </tr>
</div>
        <tr align="center"><td><hr class="struk-hr"></td></tr>
        <tr>
            <td>
                #<?php echo $data['id_transaksi']?> | <?php echo date('Y-m-d',strtotime($data['tanggal']))?>
            </td>
        </tr>
        <tr><td><hr class="struk-hr"></td></tr>
    </table>
    <table width ="500" border="0" cellpadding="3" cellspacing="0"align="center" class="struk-table">
        <tr>
            <td><?php echo $nama;?></td>
            <td><?php echo $jumlah;?></td>
            <td align="right"><?php echo number_format($harga);?></td>
            <td align="right"><?php echo number_format($total);?></td>
        </tr>
        <tr>
            <td colspan="4"><hr></td>
        </tr>
        <tr class="struk-total">
            <td align="right" colspan="3">Total</td>
            <td align="right"><?php echo number_format($total);?></td>
        </tr>
        <tr>
            <td align="right" colspan="3">Bayar</td>
            <td align="right"><?php echo number_format($bayar);?></td>
        </tr>
        <tr>
            <td align="right" colspan="3">Kembali</td>
            <td align="right"><?php echo number_format($bayar - $total);?></td>
        </tr>
    </table>
    <table width="500" border="0" cellpadding="1" cellspacing="0"align="center">
        <tr><td><hr class="struk-hr"></td></tr>
        <div class="thanks">
        <tr>
            <th>Terima Kasih, Selamat Belanja Kembali</th>
        </tr>
        </div>
    </table>
</div>
</body>
</html>