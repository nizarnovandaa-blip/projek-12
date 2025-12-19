<?php
// NIM: [Masukkan NIM Anda] | Nama: [Masukkan Nama Anda]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
        }

        .identitas {
            background: linear-gradient(135deg, #6fb1fc, #4364f7);
            padding: 15px;
            color: white;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            font-weight: bold;
        }

        h2 {
            color: #333;
            margin-bottom: 15px;
        }

        .form-container {
            background: white;
            padding: 25px;
            max-width: 600px;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="number"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 5px;
        }

        .radio-group,
        .checkbox-group {
            margin-bottom: 18px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            border: none;
            padding: 12px 20px;
            color: white;
            font-weight: bold;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #3c8b42;
        }
    </style>
</head>

<body>

    <div class="identitas">
        NIM: A12.2024.07189 | Nama: Muhammad Nizar Novanda
    </div>

    <h2>Form Input Mahasiswa</h2>

    <div class="form-container">
        <form action="simpanDataMhs.php" method="POST">

            <label>NIM:</label>
            <input type="text" name="nim" required>

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Tempat Lahir:</label>
            <input type="text" name="tempatlahir" required>

            <label>Tanggal Lahir:</label>
            <input type="date" name="tanggallahir" required>

            <label>Jumlah Saudara:</label>
            <input type="number" name="jmlSaudara" required>

            <label>Alamat:</label>
            <textarea rows="4" name="alamat"></textarea>

            <label>Kota:</label>
            <select name="kota">
                <option>Semarang</option>
                <option>Solo</option>
                <option>Brebes</option>
                <option>Kudus</option>
                <option>Demak</option>
                <option>Salatiga</option>
            </select>

            <div class="radio-group">
                <label>Jenis Kelamin:</label>
                <input type="radio" name="jk" value="L" required> Laki-laki
                <input type="radio" name="jk" value="P" required> Perempuan
            </div>

            <div class="radio-group">
                <label>Status:</label>
                <input type="radio" name="statusKeluarga" value="K" required> Kawin
                <input type="radio" name="statusKeluarga" value="B" required> Belum Kawin
            </div>

            <div class="checkbox-group">
                <label>Hobi:</label>
                <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
                <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga <br>
                <input type="checkbox" name="hobi[]" value="Musik"> Musik <br>
                <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
            </div>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Simpan">
        </form>
    </div>

</body>
</html>
