
<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["update"])) {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$plat = trim($_POST["plat"] ?? "");
$merk = trim($_POST["merk"] ?? "");
$tahun = filter_var(
    $_POST["tahun"] ?? null,
    FILTER_VALIDATE_INT
);
$status = $_POST["status"] ?? "";

if (
    !$id || $id < 1 ||
    $plat === "" ||
    $merk === "" ||
    strlen($plat) > 15 ||
    strlen($merk) > 100 ||
    $tahun === false ||
    $tahun < 1901 ||
    $tahun > 2155 ||
    !in_array($status, ["Tersedia", "Disewa"], true)
) {
    die("Data tidak valid. Silakan periksa kembali.");
}

$query = "UPDATE armada
          SET plat = ?, merk = ?, tahun = ?, status = ?
          WHERE id_armada = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssisi",
    $plat,
    $merk,
    $tahun,
    $status,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit;
}

echo "Gagal memperbarui data armada.";

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
