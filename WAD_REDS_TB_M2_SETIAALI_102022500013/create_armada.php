
<?php
include 'connect.php';

if (isset($_POST['create'])) {
    $plat = $_POST['plat'];
    $merk = $_POST['merk'];
    $tahun = $_POST['tahun'];
    $status = $_POST['status'];

    $query = "INSERT INTO armada (plat, merk, tahun, status)
              VALUES ('$plat', '$merk', '$tahun', '$status')";

    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: index.php");
        exit;
    } else {
        echo "
        <script>
            alert('Gagal menambahkan armada');
            window.location='index.php';
        </script>
        ";
        exit;
    }
}
?>
