
<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = mysqli_query(
        $conn,
        "DELETE FROM pelanggan WHERE id = '$id'"
    );

    if ($query && mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Data pelanggan berhasil dihapus!');
                window.location='pelanggan.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal dihapus atau tidak ditemukan.');
                window.location='pelanggan.php';
              </script>";
    }
} else {
    header("Location: pelanggan.php");
    exit;
}
?>
