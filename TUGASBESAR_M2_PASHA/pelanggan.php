
<?php
include 'koneksi.php';

// data pelanggan dari database
$query = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Data Pelanggan</h1>

    <a href="tambah-pelanggan.php" class="btn">
        + Tambah Pelanggan
    </a>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['no_hp']); ?></td>

                <td>
                    <a
                        href="edit-pelanggan.php?id=<?php echo urlencode($row['id']); ?>"
                        class="edit"
                    >Edit</a>

                    <a
                        href="hapus-pelanggan.php?id=<?php echo urlencode($row['id']); ?>"
                        class="hapus"
                        onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"
                    >Hapus</a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>
