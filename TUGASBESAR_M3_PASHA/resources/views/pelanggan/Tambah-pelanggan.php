
<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $query = "INSERT INTO pelanggan (id, nama, email, no_hp)
              VALUES ('$id', '$nama', '$email', '$no_hp')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data pelanggan berhasil ditambahkan!');
                window.location='pelanggan.php';
              </script>";
        exit;
    } else {
        $pesan = "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Tambah Pelanggan</h1>

    <?php if (isset($pesan)) { ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST">
        <label for="id">ID Pelanggan</label>
        <input type="text" id="id" name="id" required>

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="no_hp">No HP</label>
        <input type="tel" id="no_hp" name="no_hp" required>

        <button type="submit" name="simpan" class="btn">
            Simpan
        </button>

        <a href="pelanggan.php" class="btn btn-kembali">
            Kembali
        </a>
    </form>
</div>

</body>
</html>
