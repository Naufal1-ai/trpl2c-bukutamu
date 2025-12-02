<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

    <div class="container mt-5">
        <h1 class="mb-4">Input Buku Tamu</h1>
        <?php
        require 'koneksi.php';

        if (isset($_GET['id'])) {
            $id_to_delete = $_GET['id'];

            // Melakukan sanitasi input
            $id_clean = mysqli_real_escape_string($koneksi, $id_to_delete);

            $query = "DELETE FROM tamu WHERE id='$id_clean'";
            $hapus = mysqli_query($koneksi, $query);

            if ($hapus) {
                header("location:index.php");
                exit;
            } else {
                // Tampilkan error jika gagal
                die("Gagal menghapus data: " . mysqli_error($koneksi));
            }
        } else {
            // Redirect jika ID tidak disediakan (Ini adalah mekanisme keamanan)
            header("location:index.php");
            exit;
        }
        ?>
        <form action="proses.php" method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="Email" class="form-label">Email</label>
                <input type="email" class="form-control" id="Email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="komentar" class="form-label">Komentar</label>
                <textarea class="form-control" id="komentar" name="komentar" rows="3"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            <a href="index.php" class="btn btn-secondary">List Tamu</a>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>