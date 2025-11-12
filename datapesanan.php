<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style/bootstrap.css">
    <title>Data Pemesanan - Memphis Fried Chicken</title>
</head>
<body>

    <div class="container border">
        <h2 class="mt-3">Data Semua Pemesanan</h2>
        <p>Menampilkan data yang tersimpan di <code>data/data.json</code></p>

        <?php
        // Tentukan path ke file JSON
        $berkas = "data/data.json";

        // Cek apakah file ada dan tidak kosong
        if (file_exists($berkas) && filesize($berkas) > 0) {
            // Baca file JSON
            $dataJson = file_get_contents($berkas);
            // Decode JSON ke array PHP
            $dataPesanan = json_decode($dataJson, true);

            // Cek jika dataPesanan adalah array dan tidak kosong
            if (is_array($dataPesanan) && !empty($dataPesanan)) {
        ?>
                <table class="table table-striped table-bordered mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Cabang</th>
                            <th>Dada Ayam</th>
                            <th>Paha Ayam</th>
                            <th>Nasi</th>
                            <th>Teknik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 1;
                        // Loop data dan tampilkan di baris tabel
                        foreach ($dataPesanan as $pesanan) {
                            echo "<tr>";
                            echo "<td>" . $nomor++ . "</td>";
                            // Gunakan '??' untuk menghindari error jika key tidak ada
                            echo "<td>" . htmlspecialchars($pesanan['cabang'] ?? '-') . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['dada'] ?? '0') . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['paha'] ?? '0') . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['nasi'] ?? '0') . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['teknik'] ?? '-') . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

        <?php
            } else {
                // Tampilkan pesan jika file JSON ada tapi isinya kosong/invalid
                echo "<div class='alert alert-warning mt-3'>File data ditemukan, tetapi tidak ada pesanan di dalamnya.</div>";
            }
        } else {
            // Tampilkan pesan jika file JSON tidak ditemukan
            echo "<div class='alert alert-danger mt-3'>File <strong>data/data.json</strong> tidak ditemukan.</div>";
        }
        ?>

        <a href="index.php" class="btn btn-primary mt-3 mb-3">Kembali ke Form</a>
    </div>

</body>
</html>