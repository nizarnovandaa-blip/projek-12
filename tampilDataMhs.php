<?php
// NIM: [A12.2024.07189] | Nama: [Muhammad Nizar Novanda]
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY Id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .identitas {
            background-color: #e3f2ff;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #9acbff;
            border-radius: 8px;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin-top: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            word-break: break-word;
            font-size: 14px;
        }
        th {
            background: linear-gradient(135deg, #6ea8ff, #9c6bff);
            color: white;
            text-align: center;
        }
        .aksi a {
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        .koreksi {
            background: #ffc107;
            color: black;
        }
        .hapus {
            background: #dc3545;
            color: white;
        }
        .aksi a:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="identitas">
    NIM: <b>A12.2024.07189</b> | Nama: <b>Muhammad Nizar Novanda</b>
</div>

<h2>Daftar Data Mahasiswa</h2>
<a href="tambahDataMhs.php">➕ Tambah Data Baru</a>

<table>
    <tr>
        <th>ID</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Tempat Lahir</th>
        <th>Tanggal Lahir</th>
        <th>Jml Sdr</th>
        <th>Alamat</th>
        <th>Kota</th>
        <th>JK</th>
        <th>Status</th>
        <th>Hobi</th>
        <th>Email</th>
        <th>Password</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $row['Id']; ?></td>
        <td><?= $row['Nim']; ?></td>
        <td><?= $row['Nama']; ?></td>
        <td><?= $row['tempatLahir']; ?></td>
        <td><?= $row['tanggalLahir']; ?></td>
        <td><?= $row['jmlSaudara']; ?></td>
        <td><?= $row['Alamat']; ?></td>
        <td><?= $row['Kota']; ?></td>
        <td><?= $row['Jeniskelamin']; ?></td>
        <td><?= $row['Statuskeluarga']; ?></td>
        <td><?= $row['Hobi']; ?></td>
        <td><?= $row['Email']; ?></td>
        <td><?= $row['Pass']; ?></td>
        <td class="aksi">
            <a class="koreksi" href="koreksiDataMhs.php?kode=<?= $row['Id']; ?>">Koreksi</a>
            <a class="hapus" href="hapusDataMhs.php?kode=<?= $row['Id']; ?>"
               onclick="return confirm('Yakin dihapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
