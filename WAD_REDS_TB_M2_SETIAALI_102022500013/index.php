
<?php
$conn = new mysqli("localhost", "root", "", "rental_mobil");

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Proses tambah armada
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["tambah_armada"])) {

    $plat = trim($_POST["plat"]);
    $merk = trim($_POST["merk"]);
    $tahun = (int) $_POST["tahun"];
    $status = $_POST["status"];

    if ($plat !== "" && $merk !== "" &&
        $tahun >= 1901 && $tahun <= 2155 &&
        in_array($status, ["Tersedia", "Disewa"], true)) {

        $stmt = $conn->prepare(
            "INSERT INTO armada (plat, merk, tahun, status)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssis", $plat, $merk, $tahun, $status);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
}

// Ambil data armada dari database
$data_armada = $conn->query(
    "SELECT id_armada, plat, merk, tahun, status
     FROM armada ORDER BY id_armada ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Rental Mobil</title>
    <link rel="stylesheet" href="style.css"></link>
</head>

<body>

<h1>Sistem Informasi Rental Mobil</h1>

<nav>
    <button onclick="show('armada')">Armada</button>
    <button onclick="show('paket')">Paket Rental</button>
    <button onclick="show('driver')">Driver</button>
    <button onclick="show('bengkel')">Bengkel</button>
</nav>

<!-- ARMADA -->
    <h2>Data Armada</h2>

    

    <div id="formArmada">
        <h3>Form Tambah Armada</h3>

        <form method="POST">
            <label>Plat Nomor</label>
            <input type="text" name="plat"
                   placeholder="Contoh: D 1234 AB"
                   maxlength="15" required>

            <label>Merk Mobil</label>
            <input type="text" name="merk"
                   placeholder="Contoh: Toyota Avanza"
                   maxlength="100" required>

            <label>Tahun</label>
            <input type="number" name="tahun"
                   min="1901" max="2155"
                   placeholder="Contoh: 2024" required>

            <label>Status</label>
            <select name="status" required>
                <option value="Tersedia">Tersedia</option>
                <option value="Disewa">Disewa</option>
            </select>

            <button type="submit" name="tambah_armada"
                    class="btn-simpan">
                Simpan Armada
            </button>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Merk</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
         if ($data_armada->num_rows > 0): 
             $no = 1; 
             while ($row = $data_armada->fetch_assoc()): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["plat"]) ?></td>
                    <td><?= htmlspecialchars($row["merk"]) ?></td>
                    <td><?= htmlspecialchars($row["tahun"]) ?></td>
                    <td><?= htmlspecialchars($row["status"]) ?></td>
                    <td><a href="edit_armada.php?id=<?= (int)$row["id_armada"] ?>"
                   class="btn-edit">Edit</a>
                 <form action="hapus_armada.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus armada ini?');">

        <input type="hidden" name="id"
               value="<?= (int)$row["id_armada"] ?>">

        <button type="submit" class="btn-hapus">Hapus</button>
    </form></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Belum ada data armada.</td>
            </tr>
        <?php endif; ?>
    </table>
    <a href="tambah_armada.php" class="btn-tambah">
        + Tambah Armada
    </a>

</body>
</html>
