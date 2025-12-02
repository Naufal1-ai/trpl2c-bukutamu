<?php
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "INSERT INTO tamu(nama,email,komentar) VALUES ('$nama','$email','$komentar')";
    $query = $koneksi->query($sql);

    if ($query) {
        header("Location:index.php");
        exit;
    } else {
        echo "Gagal menyimpan data!";
        exit;
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "UPDATE tamu SET nama='$nama', email='$email', komentar='$komentar' WHERE id='$id'";
    $query = $koneksi->query($sql);

    if ($query) {
        header("Location:index.php");
        exit;
    } else {
        echo "Gagal mengupdate data!";
        exit;
    }
}
// Handle delete via GET id (index.php links to proses.php?id=...)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // sanitize id
    $id_clean = mysqli_real_escape_string($koneksi, $id);

    $sql = "DELETE FROM tamu WHERE id='$id_clean'";
    $query = $koneksi->query($sql);

    if ($query) {
        header("Location:index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . $koneksi->error;
        exit;
    }
}

// ❗ Tidak ada kode apa pun di bawah ini
?>
