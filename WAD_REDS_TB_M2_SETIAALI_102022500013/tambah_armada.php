
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Armada</title>
    <link rel="stylesheet" href="style.css"></link>
   
</head>
<body>

<div class="container">
    <h2>Form Tambah Armada</h2>

    <form action="proses_tambah_armada.php" method="POST">
        <label>Plat Nomor</label>
        <input type="text" name="plat"
               maxlength="15" required>

        <label>Merk Mobil</label>
        <input type="text" name="merk"
               maxlength="100" required>

        <label>Tahun</label>
        <input type="number" name="tahun"
               min="1901" max="2155" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Tersedia">Tersedia</option>
            <option value="Disewa">Disewa</option>
        </select>

        <button type="submit" name="simpan">
            Simpan Armada
        </button>

        <a href="index.php" class="kembali">Kembali</a>
    </form>
</div>

</body>
</html>
