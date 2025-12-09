<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai UTS Siswa</title>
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
            width: 400px;
            margin: 50px auto;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #5cb85c;
            padding-bottom: 10px;
        }
        .input-group {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            width: calc(100% - 10px);
            padding: 8px 5px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #5cb85c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #4cae4c;
        }
        .error-message {
            color: #d9534f;
            font-weight: bold;
            padding: 10px;
            border: 1px solid #d9534f;
            background-color: #f2dede;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-kembali:hover {
             background-color: #0056b3;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h2>Input Nilai UTS Matkul Logmat</h2>

        <?php
        if (isset($_POST['jumlah_siswa']) && is_numeric($_POST['jumlah_siswa'])) {
            $jumlah_siswa = (int)$_POST['jumlah_siswa'];
            
            $MAX_SISWA = 45;

            if ($jumlah_siswa > $MAX_SISWA) {
                echo '<div class="error-message">';
                echo 'Batas maksimal siswa adalah ' . $MAX_SISWA . ' orang.';
                echo '<p>**"Emang siswanya banyak banyak ya?"** 🤔</p>'; 
                echo 'Silakan input ulang dengan jumlah yang wajar.';
                echo '</div>';
                echo '<a href="index.html" class="btn-kembali">Kembali ke Input Awal</a>';
            } 

            elseif ($jumlah_siswa > 0) {
                echo "<p>Silakan isi data untuk **$jumlah_siswa** siswa:</p>";
                
                echo '<form action="proses_nilai.php" method="POST">';

                for ($i = 1; $i <= $jumlah_siswa; $i++) {
                    echo '<div class="input-group">';
                    echo "<h3>Siswa ke-$i</h3>";
                    echo '<label for="nama_' . $i . '">Nama Siswa:</label>';
                    echo '<input type="text" id="nama_' . $i . '" name="nama[]" required>';
                    echo '<label for="nilai_' . $i . '">Nilai UTS:</label>';
                    echo '<input type="number" id="nilai_' . $i . '" name="nilai[]" min="0" max="100" required>';
                    echo '</div>';
                }

                echo '<input type="submit" value="Hitung dan Tampilkan Hasil">';
                echo '</form>';
                
            } else {
                echo '<p class="error-message">Jumlah siswa harus lebih dari 0.</p>';
                echo '<a href="index.html" class="btn-kembali">Kembali</a>';
            }
        } else {
            echo '<p class="error-message">Akses tidak sah. Silakan mulai dari <a href="index.html">halaman awal</a>.</p>';
        }
        ?>
    </div>
</body>
</html>