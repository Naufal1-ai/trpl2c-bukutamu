<h1 class="mb-4">Input Buku Tamu</h1>
<?php
require 'koneksi.php';
$id = $_GET['key'];
$edit = $koneksi->query("SELECT*FROM tamu where id ='$id'");
$data = $edit->fetch_assoc();
?>
<form action="proses.php" method="post">
    <input type="hidden" name="id" value="<?= $data['id'] ?>>">

    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="Email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= $data['email'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="komentar" class="form-label">Komentar</label>
        <textarea class="form-control" id="komentar" name="komentar" rows="3"><?= $data['komentar'] ?></textarea>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Submit</button>
    <a href="index.php" class="btn btn-secondary">List Tamu</a>

</form>