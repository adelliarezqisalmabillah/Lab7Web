<!DOCTYPE html>
<html>
<head>
    <title>Form Data Diri</title>
</head>
<body>
    <h2>Form Input Data Diri</h2>
    <form method="post" action="">
        Nama: <input type="text" name="nama" required><br><br>
        Tanggal Lahir: <input type="date" name="tgl_lahir" required><br><br>
        Pekerjaan:
        <select name="pekerjaan" required>
            <option value="Programmer">Programmer</option>
            <option value="Desainer">Desainer</option>
            <option value="Guru">Guru</option>
            <option value="Dokter">Dokter</option>
            <option value="Mahasiswa">Mahasiswa</option>
        </select><br><br>
        <input type="submit" name="submit" value="Tampilkan">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $tgl_lahir = $_POST['tgl_lahir'];
        $pekerjaan = $_POST['pekerjaan'];

        // Hitung umur
        $umur = date_diff(date_create($tgl_lahir), date_create('today'))->y;

        // Tentukan gaji berdasarkan pekerjaan
        switch ($pekerjaan) {
            case "Programmer":
                $gaji = "Rp 8.000.000";
                break;
            case "Desainer":
                $gaji = "Rp 20.000.000";
                break;
            case "Guru":
                $gaji = "Rp 5.000.000";
                break;
            case "Dokter":
                $gaji = "Rp 12.000.000";
                break;
            case "Mahasiswa":
                $gaji = "Rp 0 (Masih belajar)";
                break;
        }

        echo "<h3>Hasil Data Diri:</h3>";
        echo "Nama: $nama<br>";
        echo "Tanggal Lahir: $tgl_lahir<br>";
        echo "Umur: $umur tahun<br>";
        echo "Pekerjaan: $pekerjaan<br>";
        echo "Gaji: $gaji<br>";
    }
    ?>
</body>
</html>
