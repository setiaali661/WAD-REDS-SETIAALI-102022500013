
<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["simpan"])) {
    header("Location: tambah_armada.php");
    exit;
}

$plat = trim($_POST["plat"] ?? "");
$merk = trim($_POST["merk"] ?? "");
$tahun = filter_var($_POST["tahun"] ?? null, FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

if (
    $plat === "" ||
    $merk === "" ||
    strlen($plat) > 15 ||
    strlen($merk) > 100 ||
    $tahun === false ||
    $tahun < 1901 ||
    $tahun > 2155 ||
    !in_array($status, ["Tersedia", "Disewa"], true)
) {
    die("Data tidak valid. Silakan kembali dan periksa form.");
}

$query = "INSERT INTO armada (plat, merk, tahun, status)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssis",
    $plat,
    $merk,
    $tahun,
    $status
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit;
}

echo "Gagal menyimpan data armada.";

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
