<?php
include 'config.php';

    if (isset($_GET['ajax']) && isset($_GET['id_buah'])) {
        $id = $_GET['id_buah'];
        $query = "SELECT nama_buah, harga_jual, stok FROM databuah WHERE id_buah = '$id'" ;
        $result = mysqli_query($koneksi, $query);

        if ($row = mysqli_fetch_assoc($result)) {
            echo json_encode([
                'nama_buah' =>  $row['nama_buah'],
                'harga_jual' => $row['harga_jual'],
                'stok' => $row['stok']
            ]); 
        }else {
            echo json_encode([
                'nama_buah' => 'Tidak ditemukan',
                'harga_jual' => '',
                'stok' => ''
            ]);
            
        }
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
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
    </ul>
</nav>
<?php
    include 'config.php';

    @$id_transaksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    @$tanggal = date('Y-m-d');
    // echo $tanggal;
    @$id_buah = @$_POST['id_buah'];
    // @$jumlah = $_GET['jumlah'];
    @$jumlah = (int)$_POST['jumlah'];
    @$bayar = $_POST['total_bayar'];
    @$simpan = $_GET['simpan'];


    if(isset($_POST['simpan'])){
        $cekstoksekarang = mysqli_query($koneksi, "SELECT * FROM databuah where id_buah = '$id_buah'");
        $data = mysqli_fetch_assoc($cekstoksekarang);

        $stoksekarang = $data['stok'];               
        if($jumlah > $stoksekarang){
            // $tambahstoksekarangdenganjumlah = $stoksekarang - $jumlah;
           echo "
            <script>
                alert('Stok saat ini tidak mencukupi, stok hanya $stoksekarang buah .');document.location='jual.php'</script>";
            
        }else {
            $simpan_transaksi = mysqli_query($koneksi, "INSERT INTO `tb_transaksi` (`id_transaksi`, `tanggal`, `id_buah`, `jumlah`, `total_bayar`) 
                                VALUES (NULL, '$tanggal', '$id_buah', '$jumlah', '$bayar');");
       
             if($simpan_transaksi){
                echo"<script>alert('Berhasil melakukan transaksi')</script>";
                header("Location: struk.php?id=" . mysqli_insert_id($koneksi));
            }else{
                echo "transaksi gagal: " . mysqli_error($koneksi);
            }
        }
        
    }
?>

<div class="content">
<h2><center>TRANSAKSI</center></h2>
<div class="form-buah-grup">
    <form action="" method="post">
        <table align="center">
            <tr>
                <td>Tanggal Transaksi</td>
                <td><input type="date" name="tanggal"></td>
            </tr>
            <tr>
                <td>Id Buah</td>
                <td><input type="number" name="id_buah" id="id_buah" /></td>
            </tr>
            <tr>
                <td>Nama Buah</td>
                <td><input type="text" name="nama_buah" id="nama_buah" readonly /></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td><input type="number" name="harga_jual" id="harga_jual" readonly /></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td><input type="number" name="stok" id="stok" readonly /></td>
            </tr>
            <tr>
                <td>Jumlah Membeli</td>
                <td><input type="number" name="jumlah" id="jumlah"/></td>
                <div id="peringatan_jumlah" style="color:red; font-size: 0.9em;"></div>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td><input type="number" name="total_harga" id="total_harga" readonly/></td>
            </tr>
            <tr>
                <td>Total Membayar</td>
                <td><input type="number" name="total_bayar" id="bayar"/></td>
                <div id="peringatan" style="color:red; font-size: 0.9em;"></div>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="simpan" id="beli" value="BUY"/></td>
            </tr>
</form>
</div>
<table border="1" cellspacing="0" cellpadding="0" align="center" id="buahTable">
    <tr>
        <th>Id Transaksi</th>
        <th>Tanggal Transaksi</th>
        <th>Id Buah</th>
        <th>Jumlah Membeli</th>
        <th>Total Membayar</th>
    </tr>

        <?php
            $sql = mysqli_query($koneksi, "SELECT * FROM tb_transaksi");
            while($data = mysqli_fetch_array($sql))
            { 
        ?>
        <tr class="buah-item">
            <td><?php echo $data['id_transaksi'];?></td>
            <td><?php echo $data['tanggal'];?></td>
            <td><?php echo $data['id_buah'];?></td>
            <td><?php echo $data['jumlah'];?></td>
            <td><?php echo $data['total_bayar'];?></td>
        </tr>
        <?php
            }
        ?>    
</table>
</div> 
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const inputID = document.getElementById("id_buah");
        const inputNama = document.getElementById("nama_buah");
        const inputJumlah = document.getElementById("jumlah");
        const inputHarga = document.getElementById("harga_jual");
        const inputTotal = document.getElementById("total_harga");
        const inputStok = document.getElementById("stok");
        const inputBayar = document.getElementById("bayar");
        const peringatan = document.getElementById("peringatan");
        const beli = document.getElementById("beli");
        const peringatanJumlah = document.getElementById("peringatan_jumlah");
        inputID.focus();

        inputID.addEventListener("input", function () {
            const id = inputID.value.trim();
            if (id === "") {
                inputNama.value = "";
                inputHarga.value ="";
                inputTotal.value ="";
                inputStok.value ="";
                return;
            }
            fetch("jual.php?ajax=1&id_buah=" + encodeURIComponent(id))
                .then(response => response.json())
                .then(data => {
                    inputNama.value = data.nama_buah;
                    inputHarga.value = data.harga_jual;
                    inputStok.value = data.stok;

                    const jumlah = parseInt(inputJumlah.value) || 0;
                    inputTotal.value = jumlah * parseInt(data.harga_jual);
                });
        });

        inputID.addEventListener("keypress", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                inputJumlah.focus();
            }
        });

        inputJumlah.addEventListener("input", function (){
            const jumlah = parseInt(this.value) || 0;
            const harga = parseInt(inputHarga.value) || 0;
            const stok = parseInt(inputStok.value) || 0;
            inputTotal.value = jumlah * harga;

            if (jumlah > stok) {
                peringatanJumlah.textContent = "Jumlah melebihi stok yang tersedia!";
                this.style.borderColor = "red";
            }else {
                peringatanJumlah.textContent = "";
                this.style.borderColor = "";
            }
        })

        inputBayar.addEventListener("input", function () {
            const uang = parseInt(this.value) || 0;
            const total = parseInt(inputTotal.value) || 0;

            if (uang < total && uang !== 0) {
                peringatan.textContent = "Uang yang dibayar kurang dari total harga!";
            }else {
                peringatan.textContent = "";
            }
        });

        beli.addEventListener("click", function (e) {
            const jumlah = parseInt(inputJumlah.value) || 0;
            const stok = parseInt(inputStok.value) || 0;
            const uang = parseInt(inputBayar.value) || 0;
            const total = parseInt(inputTotal.value) || 0;

            if(jumlah > stok) {
                alert("Jumlah pembelian melebihi stok!");
                e.preventDefault();
                return;
            }
            if(uang < total) {
                alert("Uang yang dibayar kurang!");
                e.preventDefault();
                return;
            }
        });
    });

    // document.getElementById('id_buah').addEventListener('keypress', function(e) {
    //     if (e.key === 'Enter') {
    //         e.preventDefault();
    //         document.getElementById('jumlah').focus();
    //     }
    // });
</script>
</body>
</html>