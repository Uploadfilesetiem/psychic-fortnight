<?php

// Fungsi untuk membersihkan dan memvalidasi input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// --- FUNGSI LOGIKA PHP UNTUK SETIAP SOAL ---

[cite_start]// 1. Konversi Usia ke Kategori Manusia [cite: 3]
function konversiUsia($usia) {
    $usia = (int)$usia;
    $kategori = "";

    [cite_start]if ($usia >= 0 && $usia <= 5) { // 0–5 → Balita [cite: 3]
        $kategori = "Balita";
    [cite_start]} elseif ($usia >= 6 && $usia <= 12) { // 6–12 → Anak-anak [cite: 3]
        $kategori = "Anak-anak";
    [cite_start]} elseif ($usia >= 13 && $usia <= 17) { // 13–17 → Remaja [cite: 3]
        $kategori = "Remaja";
    [cite_start]} elseif ($usia >= 18 && $usia <= 59) { // 18–59 → Dewasa [cite: 3]
        $kategori = "Dewasa";
    [cite_start]} elseif ($usia >= 60 && $usia <= 120) { // 60–120 → Lansia [cite: 3]
        $kategori = "Lansia";
    } else {
        [cite_start]$kategori = "<span class='error'>Usia tidak valid.</span> [cite: 7]";
    }
    return "Usia: **{$usia}** tahun &rarr; Kategori: **{$kategori}**";
}

[cite_start]// 2. Perhitungan Gaji Bersih Karyawan [cite: 10]
function hitungGajiBersih($nama, $gajiPokok, $tunjangan) {
    $gajiPokok = (int)$gajiPokok;
    $tunjangan = (int)$tunjangan;

    [cite_start]// Hitung Gaji Kotor = Gaji Pokok + Tunjangan [cite: 20]
    $gajiKotor = $gajiPokok + $tunjangan;

    [cite_start]// Terapkan potongan[cite: 21]:
    [cite_start]if ($gajiKotor >= 4000000) { // Jika Gaji Kotor ≥ 4.000.000, potongan 5% [cite: 22]
        $potonganPersen = 0.05;
    [cite_start]} else { // Jika Gaji Kotor < 4.000.000, potongan 2% [cite: 23]
        $potonganPersen = 0.02;
    }

    $besaranPotongan = $gajiKotor * $potonganPersen;
    [cite_start]// Hitung Gaji Bersih = Gaji Kotor - Potongan [cite: 24]
    $gajiBersih = $gajiKotor - $besaranPotongan;

    $output = "
        [cite_start]<p>Nama Karyawan: **{$nama}** [cite: 26]</p>
        [cite_start]<p>Gaji Kotor: **Rp" . number_format($gajiKotor, 0, ',', '.') . "** [cite: 27]</p>
        [cite_start]<p>Potongan (" . ($potonganPersen * 100) . "%): **Rp" . number_format($besaranPotongan, 0, ',', '.') . "** [cite: 28]</p>
        [cite_start]<p class='highlight'>Gaji Bersih: **Rp" . number_format($gajiBersih, 0, ',', '.') . "** [cite: 29]</p>";
    return $output;
}

[cite_start]// 3. Program Menghitung Biaya Parkir [cite: 31]
function hitungBiayaParkir($jenisKendaraan, $lamaParkir) {
    $lamaParkir = (int)$lamaParkir;
    $jenis = strtolower($jenisKendaraan);

    [cite_start]// Tarif parkir: Motor: Rp2.000 per jam, Mobil: Rp5.000 per jam [cite: 41, 42]
    if ($jenis == "motor") {
        $tarifPerJam = 2000;
    } elseif ($jenis == "mobil") {
        $tarifPerJam = 5000;
    } else {
        return "<p class='error'>Jenis kendaraan tidak dikenali.</p>";
    }

    [cite_start]// Total Biaya Parkir = Tarif per Jam × Lama Parkir [cite: 43]
    $totalAwal = $tarifPerJam * $lamaParkir;
    $persenDiskon = "0%";
    $besaranDiskon = 0;

    [cite_start]// Jika lama parkir lebih dari 5 jam, berikan diskon 10% dari total. [cite: 44]
    if ($lamaParkir > 5) {
        $besaranDiskon = $totalAwal * 0.10;
        $persenDiskon = "10%";
    }

    $totalAkhir = $totalAwal - $besaranDiskon;

    $output = "
        <p>Jenis Kendaraan: **" . ucfirst($jenis) . [cite_start]"** [cite: 46]</p>
        [cite_start]<p>Lama Parkir: **{$lamaParkir}** jam [cite: 47]</p>
        [cite_start]<p>Total Awal: **Rp" . number_format($totalAwal, 0, ',', '.') . "** [cite: 48]</p>
        [cite_start]<p>Diskon ({$persenDiskon}): **Rp" . number_format($besaranDiskon, 0, ',', '.') . "** [cite: 49]</p>
        [cite_start]<p class='highlight'>Total Akhir yang harus dibayar: **Rp" . number_format($totalAkhir, 0, ',', '.') . "** [cite: 50]</p>";
    return $output;
}

[cite_start]// 4. Program Menghitung Gaji Karyawan (Lembur + Bonus) [cite: 52]
function hitungGajiKaryawan($nama, $jamKerja, $jamLembur) {
    $jamKerja = (int)$jamKerja;
    $jamLembur = (int)$jamLembur;
    
    $gajiPerJam = 20000; [cite_start]// Gaji per jam: Rp20.000 [cite: 62]
    $upahLemburPerJam = 30000; [cite_start]// Upah lembur per jam: Rp30.000 [cite: 63]

    [cite_start]// Gaji Pokok = Jam Kerja × 20.000 [cite: 65]
    $gajiPokok = $jamKerja * $gajiPerJam;

    [cite_start]// Gaji Lembur = Jam Lembur × 30.000 [cite: 66]
    $gajiLembur = $jamLembur * $upahLemburPerJam;
    
    $totalGajiSementara = $gajiPokok + $gajiLembur;
    
    [cite_start]// Bonus[cite: 68]: Jika Total Gaji ≥ 1.000.000, bonus Rp50.000. Jika tidak, bonus Rp0.
    $bonus = ($totalGajiSementara >= 1000000) ? 50000 : 0;
    
    $totalGajiAkhir = $totalGajiSementara + $bonus; // Total Gaji Akhir

    $output = "
        [cite_start]<p>Nama: **{$nama}** [cite: 70]</p>
        [cite_start]<p>Jam Kerja: **{$jamKerja}** jam [cite: 71]</p>
        [cite_start]<p>Jam Lembur: **{$jamLembur}** jam [cite: 72]</p>
        [cite_start]<p>Gaji Pokok: **Rp" . number_format($gajiPokok, 0, ',', '.') . "** [cite: 73]</p>
        [cite_start]<p>Gaji Lembur: **Rp" . number_format($gajiLembur, 0, ',', '.') . "** [cite: 74]</p>
        [cite_start]<p>Bonus: **Rp" . number_format($bonus, 0, ',', '.') . "** [cite: 75]</p>
        [cite_start]<p class='highlight'>Total Gaji Akhir: **Rp" . number_format($totalGajiAkhir, 0, ',', '.') . "** [cite: 76]</p>";
    return $output;
}

[cite_start]// 5. Program Konversi Suhu (Celsius → Fahrenheit & Reamur) [cite: 78]
function konversiSuhu($suhuC) {
    $suhuC = (float)$suhuC;

    [cite_start]// Jika suhu yang dimasukkan kurang dari -273.15 (di bawah titik nol absolut), tampilkan: "Suhu tidak valid secara ilmiah." [cite: 89]
    if ($suhuC < -273.15) {
        return "<p class='error'>Suhu tidak valid secara ilmiah (di bawah titik nol absolut: $-273.15^\circ \text{C}$).</p>";
    }

    [cite_start]// Fahrenheit = (C × 9/5) + 32 [cite: 87]
    $suhuF = ($suhuC * 9 / 5) + 32;

    [cite_start]// Reamur = C × 4/5 [cite: 88]
    $suhuR = $suhuC * 4 / 5;

    $output = "
        <p>Suhu Awal (Celsius): **" . number_format($suhuC, 2) . "°C**</p>
        <p>Suhu dalam Fahrenheit: **" . number_format($suhuF, 2) . [cite_start]"°F** [cite: 91]</p>
        [cite_start]<p class='highlight'>Suhu dalam Reamur: **" . number_format($suhuR, 2) . "°R** [cite: 92]</p>";
    return $output;
}

[cite_start]// 6. Pemutusan Listrik karena Tunggakan Pembayaran [cite: 94]
function statusListrik($tunggakan) {
    $tunggakan = (int)$tunggakan;
    $status = "";
    
    [cite_start]if ($tunggakan < 0) { // Jika input kurang dari 0, tampilkan: "Input tidak valid." [cite: 107]
        $status = "<span class='error'>Input tidak valid.</span>";
    [cite_start]} elseif ($tunggakan == 0) { // Jika tunggakan = 0 bulan, tampilkan: "Listrik aktif. Tidak ada tunggakan." [cite: 103]
        $status = "<span class='success'>Listrik aktif. Tidak ada tunggakan.</span>";
    [cite_start]} elseif ($tunggakan >= 1 && $tunggakan <= 2) { // Jika tunggakan = 1–2 bulan, tampilkan: "Peringatan! Segera lakukan pembayaran." [cite: 104]
        $status = "<span class='warning'>Peringatan! Segera lakukan pembayaran.</span>";
    [cite_start]} elseif ($tunggakan == 3) { // Jika tunggakan = 3 bulan, tampilkan: "Listrik dalam status pemutusan sementara." [cite: 105]
        $status = "<span class='danger'>Listrik dalam status pemutusan sementara.</span>";
    [cite_start]} else { // Jika tunggakan > 3 bulan, tampilkan: "Listrik diputus total sampai seluruh tagihan lunas." [cite: 106]
        $status = "<span class='danger'>Listrik diputus total sampai seluruh tagihan lunas.</span>";
    }

    return "Jumlah Tunggakan: **{$tunggakan}** bulan &rarr; Status: **{$status}**";
}

// --- PROSES SUBMIT FORM ---
$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pengecekan dan pemanggilan fungsi berdasarkan input form yang disubmit
    if (isset($_POST['submit1']) && isset($_POST['usia'])) {
        $results[1] = konversiUsia(sanitizeInput($_POST['usia']));
    }

    if (isset($_POST['submit2']) && isset($_POST['namaKaryawan'])) {
        $results[2] = hitungGajiBersih(
            sanitizeInput($_POST['namaKaryawan']),
            sanitizeInput($_POST['gajiPokok']),
            sanitizeInput($_POST['tunjangan'])
        );
    }
    
    if (isset($_POST['submit3']) && isset($_POST['jenisKendaraan'])) {
        $results[3] = hitungBiayaParkir(
            sanitizeInput($_POST['jenisKendaraan']),
            sanitizeInput($_POST['lamaParkir'])
        );
    }

    if (isset($_POST['submit4']) && isset($_POST['namaKaryawan2'])) {
        $results[4] = hitungGajiKaryawan(
            sanitizeInput($_POST['namaKaryawan2']),
            sanitizeInput($_POST['jamKerja']),
            sanitizeInput($_POST['jamLembur'])
        );
    }

    if (isset($_POST['submit5']) && isset($_POST['suhuC'])) {
        $results[5] = konversiSuhu(sanitizeInput($_POST['suhuC']));
    }

    if (isset($_POST['submit6']) && isset($_POST['tunggakan'])) {
        $results[6] = statusListrik(sanitizeInput($_POST['tunggakan']));
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>6 Soal Praktikum PHP (Ganjil)</title>
    <style>
        /* Desain CSS Modern */
        :root {
            --primary: #4A90E2; /* Biru */
            --secondary: #50E3C2; /* Tosca */
            --background: #f4f7f6;
            --card-bg: #ffffff;
            --text-color: #333;
            --error: #FF3B30; /* Merah */
            --success: #4CD964; /* Hijau */
            --warning: #FFCC00; /* Kuning */
            --danger: #FF3B30; /* Merah */
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--background);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
        }

        h1 {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--primary);
            margin-bottom: 30px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 25px;
            border-top: 5px solid var(--primary);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .card h2 {
            color: var(--primary);
            margin-top: 0;
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 10px;
            font-size: 1.5em;
        }

        form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #555;
        }

        form input[type="text"],
        form input[type="number"],
        form select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box; 
        }

        form button {
            background-color: var(--primary);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }

        form button:hover {
            background-color: #3870b9;
        }
        
        /* Hasil Output Styling */
        .result-box {
            margin-top: 20px;
            padding: 15px;
            border-left: 5px solid var(--secondary);
            background-color: #e6fffb;
            border-radius: 6px;
        }

        .result-box p {
            margin: 5px 0;
            line-height: 1.5;
        }

        .result-box strong {
            font-weight: 700;
        }

        .result-box .highlight {
            font-weight: bold;
            color: var(--primary);
            font-size: 1.1em;
            border-top: 1px dashed #ccc;
            padding-top: 5px;
            margin-top: 10px;
        }
        
        .error { color: var(--error); font-weight: bold; }
        .success { color: var(--success); font-weight: bold; }
        .warning { color: var(--warning); font-weight: bold; }
        .danger { color: var(--danger); font-weight: bold; }
        
        /* Footer */
        .footer {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #777;
        }

    </style>
</head>
<body>

<div class="container">
    <h1>6 SOAL PRAKTIKUM PHP (GANJIL)</h1>

    <div class="card">
        <h2>1. Konversi Usia ke Kategori Manusia 👶🏻👵🏻</h2>
        <form method="POST">
            <label for="usia">Usia (0-120)</label>
            <input type="number" id="usia" name="usia" min="0" required value="<?php echo isset($_POST['usia']) ? sanitizeInput($_POST['usia']) : ''; ?>">
            <button type="submit" name="submit1">Hitung Kategori</button>
            <?php if (isset($results[1])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <p><?php echo str_replace('**', '<strong>', $results[1]); ?></p>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>2. Perhitungan Gaji Bersih Karyawan 💵</h2>
        <form method="POST">
            [cite_start]<label for="namaKaryawan">Nama Karyawan [cite: 17]</label>
            <input type="text" id="namaKaryawan" name="namaKaryawan" required value="<?php echo isset($_POST['namaKaryawan']) ? sanitizeInput($_POST['namaKaryawan']) : ''; ?>">
            
            [cite_start]<label for="gajiPokok">Gaji Pokok (Rp) [cite: 18]</label>
            <input type="number" id="gajiPokok" name="gajiPokok" min="0" required value="<?php echo isset($_POST['gajiPokok']) ? sanitizeInput($_POST['gajiPokok']) : ''; ?>">
            
            [cite_start]<label for="tunjangan">Tunjangan (Rp) [cite: 19]</label>
            <input type="number" id="tunjangan" name="tunjangan" min="0" required value="<?php echo isset($_POST['tunjangan']) ? sanitizeInput($_POST['tunjangan']) : ''; ?>">
            
            <button type="submit" name="submit2">Hitung Gaji Bersih</button>
            <?php if (isset($results[2])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <?php echo str_replace('**', '<strong>', $results[2]); ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>3. Program Menghitung Biaya Parkir 🅿️</h2>
        <form method="POST">
            [cite_start]<label for="jenisKendaraan">Jenis Kendaraan [cite: 38]</label>
            <select id="jenisKendaraan" name="jenisKendaraan" required>
                <option value="Motor" <?php echo (isset($_POST['jenisKendaraan']) && $_POST['jenisKendaraan'] == 'Motor') ? 'selected' : ''; [cite_start]?>>Motor (Rp2.000/jam) [cite: 41]</option>
                <option value="Mobil" <?php echo (isset($_POST['jenisKendaraan']) && $_POST['jenisKendaraan'] == 'Mobil') ? 'selected' : ''; [cite_start]?>>Mobil (Rp5.000/jam) [cite: 42]</option>
            </select>
            
            [cite_start]<label for="lamaParkir">Lama Parkir (jam) [cite: 39]</label>
            <input type="number" id="lamaParkir" name="lamaParkir" min="1" required value="<?php echo isset($_POST['lamaParkir']) ? sanitizeInput($_POST['lamaParkir']) : ''; ?>">
            
            <button type="submit" name="submit3">Hitung Biaya</button>
            <?php if (isset($results[3])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <?php echo str_replace('**', '<strong>', $results[3]); ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>4. Program Menghitung Gaji Karyawan (Bonus) 💰</h2>
        <form method="POST">
            [cite_start]<label for="namaKaryawan2">Nama Karyawan [cite: 59]</label>
            <input type="text" id="namaKaryawan2" name="namaKaryawan2" required value="<?php echo isset($_POST['namaKaryawan2']) ? sanitizeInput($_POST['namaKaryawan2']) : ''; ?>">
            
            [cite_start]<label for="jamKerja">Jam Kerja [cite: 60]</label>
            <input type="number" id="jamKerja" name="jamKerja" min="0" required value="<?php echo isset($_POST['jamKerja']) ? sanitizeInput($_POST['jamKerja']) : ''; ?>">
            
            [cite_start]<label for="jamLembur">Jam Lembur [cite: 61]</label>
            <input type="number" id="jamLembur" name="jamLembur" min="0" required value="<?php echo isset($_POST['jamLembur']) ? sanitizeInput($_POST['jamLembur']) : ''; ?>">
            
            <button type="submit" name="submit4">Hitung Total Gaji</button>
            <?php if (isset($results[4])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <?php echo str_replace('**', '<strong>', $results[4]); ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>5. Program Konversi Suhu (C → F & R) 🌡️</h2>
        <form method="POST">
            [cite_start]<label for="suhuC">Suhu dalam Celsius (°C) [cite: 85]</label>
            <input type="number" id="suhuC" name="suhuC" step="any" required value="<?php echo isset($_POST['suhuC']) ? sanitizeInput($_POST['suhuC']) : ''; ?>">
            
            <button type="submit" name="submit5">Konversi Suhu</button>
            <?php if (isset($results[5])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <?php echo str_replace('**', '<strong>', $results[5]); ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>6. Pemutusan Listrik (Tunggakan) 💡</h2>
        <form method="POST">
            [cite_start]<label for="tunggakan">Jumlah Bulan Menunggak (≥ 0) [cite: 101]</label>
            <input type="number" id="tunggakan" name="tunggakan" min="0" required value="<?php echo isset($_POST['tunggakan']) ? sanitizeInput($_POST['tunggakan']) : ''; ?>">
            
            <button type="submit" name="submit6">Cek Status</button>
            <?php if (isset($results[6])): ?>
                <div class="result-box">
                    <h3>Hasil:</h3>
                    <p><?php echo str_replace('**', '<strong>', $results[6]); ?></p>
                </div>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="footer">
        [cite_start]*Jangan lupa membuat laporan seperti biasanya dengan Office Word[cite: 2].
    </div>

</div>

</body>
</html>