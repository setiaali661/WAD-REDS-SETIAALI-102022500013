
<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID armada tidak valid.");
}

$query = "DELETE FROM armada WHERE id_armada = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit;
}

echo "Gagal menghapus data armada.";

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
