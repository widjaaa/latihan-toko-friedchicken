<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Panggil library CSS di sini, sesuai INSTRUKSI KERJA #2 -->
	<link rel="stylesheet" href="style/bootstrap.css">
	<title>Memphis Fried Chicken</title>
</head>
<body>
    <?php
        //Definisikan array berisi lokasi cabang di sini, sesuai INSTRUKSI KERJA #3
	$cabang = ['Cikarang', 'Bekasi', 'Karawang', 'Bogor'];

        //Urutkan array yang telah didefinisikan di atas di sini, sesuai INSTRUKSI KERJA #4
	sort($cabang);
    
    ?>

	<div class="container border">
		<!-- Tampilkan logo MFC sesuai INSTRUKSI KERJA #1a -->
		<img src="image/logo_mfc.JPG" alt="">
		<h2>Form Pemesanan</h2>
		<br>
		<form action="index.php" method="post" id="formPerhitungan">
			<div class="row mb-3">
				<!-- Masukkan dropdown berisi pilihan cabang di sini, sesuai INSTRUKSI KERJA #1b dan #5 -->
				<label for="cabang" class="col-md-3 col-form-label">Pilih Cabang: </label>
				<select name="cabang" id="cabang" class="col-md-2">
					<option value="" selected disabled>-Cabang-</option>
						<?php
						foreach($cabang as $daftar_cabang){
							echo "<option value='$daftar_cabang'>$daftar_cabang</option>";
						}
						?>
            	</select>
			</div>

			<div class="row mb-3">
				<label for="jmlDada" class="col-md-3 col-form-label">Jumlah Dada Ayam</label>
				<input type="text" class="col-md-2" id="jmlDada" name="dada" placeholder="Masukkan jumlah yang diinginkan">
			</div>

			<div class="row mb-3">
				<label for="jmlPaha" class="col-md-3 col-form-label">Jumlah Paha Ayam</label>
				<input type="text" class="col-md-2" id="jmlPaha" name="paha" placeholder="Masukkan jumlah yang diinginkan">
			</div>

			<div class="row mb-3">
				<label for="jmlNasi" class="col-md-3 col-form-label">Jumlah Nasi</label>
				<input type="text" class="col-md-2" id="jmlNasi" name="nasi" placeholder="Masukkan jumlah yang diinginkan">
			</div>

			<div class="row mb-3">
				<label class="col-md-3 col-form-label">Teknik Penggorengan</label>
				<div class="col-md-9">
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="teknik" id="normal" value="Normal" checked>
						<label class="form-check-label" for="normal">
							Normal
						</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="teknik" id="speedfry" value="Speedfry">
						<label class="form-check-label" for="speedfry">
							Speedfry
						</label>
					</div>
				</div>
			</div>

			<div class="row mb-3">
                <button type="submit" class="btn btn-primary" name="hitung">Hitung</button>
			</div>
		</form>
		<div class="row mb-3">
			<div class="col-md-9">
				<a href="datapesanan.php" class="btn btn-success">Lihat Data Pesanan</a>
			</div>
    	</div>
	</div>

	<?php

	if(isset($_POST['hitung'])) {

        //mengambil data pesanan dari form
		$dataPesanan = array(
            'cabang' => $_POST['cabang'],
			'dada' => $_POST['dada'],
			'paha' => $_POST['paha'],
			'nasi' => $_POST['nasi'],
			'teknik' => $_POST['teknik'] ?? 'Normal'
		);

        //Simpan jumlah masing-masing item yang dipesan dalam variabel-variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #6
		$jmlDada = $_POST['dada'] ?? 0;
		$jmlPaha = $_POST['paha'] ?? 0;
		$jmlNasi = $_POST['nasi'] ?? 0;
		

        //Simpan cabang yang dipilih dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #7
		$cabang = $_POST['cabang'] ?? 'Tidak dipilih';
        
        //Simpan pilihan cara menggoreng dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #8
		$pilihanGoreng = $_POST['teknik'] ?? 'Normal';
        $speedFry = ($pilihanGoreng === 'Speedfry');
        //Gunakan pencabangan untuk menentukan harga satuan per item di sini, sesuai INSTRUKSI KERJA #9
		$hrgDada = 11000;
		$hrgPaha = 8000;
		$hrgNasi = 5000;

		if ($cabang === 'Cikarang') {
            $hrgDada += 1000;
            $hrgPaha += 1000;
            $hrgNasi += 1000;
		}
		if ($speedFry === TRUE) {
            $hrgDada += 3000;
            $hrgPaha += 3000;
            // g ngaruh ke harga nasi
        }
		// Implementasikan fungsi hitung_total_harga_item di sini, sesuai INSTRUKSI KERJA #10 
		/**
         * Fungsi ini menghitung total harga untuk satu jenis item.
         * Mengalikan jumlah item yang dipesan dengan harga satuan item tersebut.
         */
		function hitung_total_harga_item($jumlah_item, $harga_satuan_item){
			return $jumlah_item * $harga_satuan_item;
		}

		// Gunakan fungsi hitung_total_harga_item untuk menghitung total harga masing-masing item di sini, sesuai INSTRUKSI KERJA #11
		$totDada = hitung_total_harga_item($jmlDada, $hrgDada);
		$totPaha = hitung_total_harga_item($jmlPaha, $hrgPaha);
		$totNasi = hitung_total_harga_item($jmlNasi, $hrgNasi);

		// Hitung total harga semua item yang harus dibayar di sini, sesuai INSTRUKSI KERJA #12
		$totalHarga = $totDada + $totPaha + $totNasi;


		// Simpan data pemesanan ke dalam file JSON di sini, sesuai INSTRUKSI KERJA #13
		$berkas = "data/data.json";
		$data_lama = file_exists($berkas) ? json_decode(file_get_contents($berkas), true) : [];
		$data_lama[] = $dataPesanan;
		$dataJson = json_encode($data_lama, JSON_PRETTY_PRINT);
		file_put_contents($berkas, $dataJson);

		//	Menampilkan data pemesanan.
		//  KODE DI BAWAH INI TIDAK PERLU DIMODIFIKASI!!!
		echo "
		<br/>
		<div class='container'>
		<div class='row'>
		<!-- Menampilkan cabang. -->
		<div class='col-lg-5'>Cabang:</div>
		<div class='col-lg-5'>".$cabang." </div>
		</div>
		<div class='row'>
		<!-- Menampilkan apakah teknik speed fry digunakan. -->
		<div class='col-lg-5'>Menggunakan teknik speed fry:</div>
		<div class='col-lg-5'>".($speedFry ? 'Ya' : 'Tidak')."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah dada ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Dada Ayam:</div>
		<div class='col-lg-5'>".$jmlDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga dada ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga dada ayam. -->
		<div class='col-lg-5'>Total Harga Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$totDada."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah paha ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Paha Ayam:</div>
		<div class='col-lg-5'>".$jmlPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga paha ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga paha ayam. -->
		<div class='col-lg-5'>Total Harga Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$totPaha."</div>
		</div>
        <br>
		<!-- Menampilkan jumlah nasi yang dipesan. -->
		<div class='row'>
		<div class='col-lg-5'>Jumlah Nasi:</div>
		<div class='col-lg-5'>".$jmlNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga nasi per satuan. -->
		<div class='col-lg-5'>Harga Satuan Nasi:</div>
		<div class='col-lg-5'>Rp ".$hrgNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga nasi. -->
		<div class='col-lg-5'>Total Harga Nasi:</div>
		<div class='col-lg-5'>Rp ".$totNasi."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan Total Keseluruhan. -->
		<div class='col-lg-5'>Total Harga Keseluruhan:</div>
		<div class='col-lg-5'>Rp ".$totalHarga." </div>
		</div>
		";
	}
	?>

</body>
</html>