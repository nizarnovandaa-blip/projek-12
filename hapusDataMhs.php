<?php
include "koneksi.php"; // ⬅️ WAJIB ADA

// ambil kode dari URL
$kode = $_GET['kode'];

// query hapus data
$query = mysqli_query($koneksi, "DELETE FROM mhs WHERE Id='$kode'");

// cek berhasil atau tidak
if ($query) {
    header("Location: tampilDataMhs.php");
} else {
    echo "Data gagal dihapus!";
}
?>
