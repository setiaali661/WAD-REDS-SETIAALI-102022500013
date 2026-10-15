
<?php
include "koneksi.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID armada tidak valid.");
}

$query = "SELECT * FROM armada WHERE id_armada = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data armada tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Armada</title>
      <link rel="stylesheet" href="style.css"></link>
  
</head>

<body>

<div class="container">
    <h2>Form Edit Armada</h2>

    <form action="proses_edit_armada.php" method="POST">

        <input type="hidden" name="id"
               value="<?= (int)$data['id_armada'] ?>">

        <label>Plat Nomor</label>
        <input type="text" name="plat"
               maxlength="15" required
               value="<?= htmlspecialchars($data['plat'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Merk Mobil</label>
        <input type="text" name="merk"
               maxlength="100" required
               value="<?= htmlspecialchars($data['merk'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Tahun</label>
        <input type="number" name="tahun"
               min="1901" max="2155" required
               value="<?= htmlspecialchars($data['tahun'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Status</label>
        <select name="status" required>
            <option value="Tersedia"
                <?= $data['status'] == 'Tersedia' ? 'selected' : '' ?>>
                Tersedia
            </option>

            <option value="Disewa"
                <?= $data['status'] == 'Disewa' ? 'selected' : '' ?>>
                Disewa
            </option>
        </select>

        <button type="submit" name="update">
            Simpan Perubahan
        </button>

        <a href="index.php" class="kembali">Kembali</a>

    </form>
</div>

</body>
</html>
