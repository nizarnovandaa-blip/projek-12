<?php
// NIM: [A12.2024.07189] | Nama: [Muhammad Nizar Novanda]
include "koneksi.php";

// Fungsi sanitasi data
function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data dan sanitasi dari input form
$xnim = bersih($_POST['nim'] ?? '');
$xnama = bersih($_POST['nama'] ?? '');
$xtempatlahir = bersih($_POST['tempatlahir'] ?? '');
$xtanggallahir = bersih($_POST['tanggallahir'] ?? '');
// Konversi format tanggal untuk dimasukkan ke database (Y-m-d)
$xtgllahir = date("Y-m-d", strtotime($xtanggallahir)); 
$xjmlSaudara = bersih($_POST['jmlSaudara'] ?? '');
$xalamat = bersih($_POST['alamat'] ?? '');
$xkota = bersih($_POST['kota'] ?? '');
$xjk = bersih($_POST['jk'] ?? '');         // L / P
$xstatusKeluarga = bersih($_POST['statusKeluarga'] ?? ''); // K / B
$xhobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$xemail = bersih($_POST['email'] ?? '');
$xraw_password = bersih($_POST['password'] ?? ''); 

// Lakukan validasi pada password asli (panjang, kompleksitas, dll.)
if (empty($xraw_password) || strlen($xraw_password) < 10) {
    die("Password minimal 10 karakter.");
}

// Hashing password menggunakan password_hash()
$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

// Menggunakan prepared statement untuk keamanan
$sql1 = "INSERT INTO mhs (nim, nama, tempatlahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, statusKeluarga, hobi, email, pass) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                                                                        // 11 s untuk 11 kolom bertipe string/varchar/date/int
$stmt = $koneksi->prepare($sql1); 
// Semua kolom dianggap string/varchar (s), kecuali jika Anda menggunakan bind_param yang lebih ketat.
// Di sini, kita menggunakan 11 's' untuk 11 kolom yang di-bind.
$stmt->bind_param("ssssssssssss", $xnim, $xnama, $xtempatlahir, $xtgllahir, $xjmlSaudara, $xalamat, $xkota, $xjk, $xstatusKeluarga, $xhobi, $xemail, $hashed_password);

if ($stmt->execute()) {
    echo "Data berhasil disimpan! <br>";
    echo "<a href='tampilDataMhs.php'>Lihat Data</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}

$koneksi->close();
$stmt->close();
?>