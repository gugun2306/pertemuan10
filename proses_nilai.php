<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pengolahan Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 900px;
            margin: 50px auto;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .summary {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #28a745;
            background-color: #e9f7eb;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
        }
        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-kembali:hover {
             background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hasil Pengolahan Nilai UTS Pemrograman</h2>

        <?php
        if (isset($_POST['nama']) && isset($_POST['nilai']) && is_array($_POST['nama']) && is_array($_POST['nilai'])) {
            
            $nama_siswa = $_POST['nama'];
            $nilai_siswa = $_POST['nilai'];
            $jumlah_siswa = count($nama_siswa);
            $total_nilai = 0;
            $data_hasil = [];

            foreach ($nama_siswa as $key => $nama) {
                $nilai = (int)$nilai_siswa[$key];
                $total_nilai += $nilai;

                if ($nilai >= 80) {
                    $kategori = 'A (Sangat Baik)';
                } elseif ($nilai >= 70) {
                    $kategori = 'B (Baik)';
                } elseif ($nilai >= 60) {
                    $kategori = 'C (Cukup)';
                } else {
                    $kategori = 'D (Kurang)';
                }

                $data_hasil[] = [
                    'nama' => htmlspecialchars($nama),
                    'nilai' => $nilai,
                    'kategori' => $kategori
                ];
            }

            $rata_rata = $jumlah_siswa > 0 ? $total_nilai / $jumlah_siswa : 0;
            
            echo '<table>';
            echo '<thead><tr><th>No</th><th>Nama Siswa</th><th>Nilai UTS</th><th>Kategori</th></tr></thead>';
            echo '<tbody>';
            
            $no = 1;
            foreach ($data_hasil as $data) {
                echo '<tr>';
                echo '<td>' . $no++ . '</td>';
                echo '<td>' . $data['nama'] . '</td>';
                echo '<td>' . $data['nilai'] . '</td>';
                echo '<td>' . $data['kategori'] . '</td>';
                echo '</tr>';
            }
            
            echo '</tbody>';
            echo '</table>';

            echo '<div class="summary">';
            echo '<p>Total Nilai dari ' . $jumlah_siswa . ' siswa adalah: **' . $total_nilai . '**</p>';
            echo '<p>Rata-rata Nilai UTS Pemrograman adalah: **' . number_format($rata_rata, 2) . '**</p>';
            echo '</div>';

        } else {
            echo '<p style="color: red;">Tidak ada data yang diterima.</p>';
        }
        ?>

        <a href="index.html" class="btn-kembali">Kembali ke Input Awal</a>
    </div>
</body>
</html>