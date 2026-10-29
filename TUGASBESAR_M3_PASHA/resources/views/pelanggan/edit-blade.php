
<?php
include 'koneksi.php';

// ID pelanggan dari URL
if (!isset($_GET['id'])) {
    echo "ID pelanggan tidak ditemukan.";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// data pelanggan berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id = '$id'");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "Data pelanggan tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($query);

// Memproses perubahan data
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $update = "UPDATE pelanggan
               SET nama = '$nama',
                   email = '$email',
                   no_hp = '$no_hp'
               WHERE id = '$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Data pelanggan berhasil diperbarui!');
                window.location='pelanggan.php';
              </script>";
        exit;
    } else {
        $pesan = "Gagal memperbarui data: " . mysqli_error($conn);
    }

    $data['nama'] = $nama;
    $data['email'] = $email;
    $data['no_hp'] = $no_hp;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Edit Pelanggan</h1>

    <?php if (isset($pesan)) { ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST">
        <label for="id">ID Pelanggan</label>
        <input
            type="text"
            id="id"
            value="<?php echo htmlspecialchars($data['id']); ?>"
            readonly
        >

        <label for="nama">Nama</label>
        <input
            type="text"
            id="nama"
            name="nama"
            value="<?php echo htmlspecialchars($data['nama']); ?>"
            required
        >

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($data['email']); ?>"
            required
        >

        <label for="no_hp">No HP</label>
        <input
            type="tel"
            id="no_hp"
            name="no_hp"
            value="<?php echo htmlspecialchars($data['no_hp']); ?>"
            required
        >

        <button type="submit" name="update" class="btn">
            Simpan Perubahan
        </button>

        <a href="pelanggan.php" class="btn btn-kembali">
            Kembali
        </a>
    </form>
</div>

</body>
</html>
