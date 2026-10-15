$conn = new mysqli(
    "localhost",
    "root",
    "",
    "db_armada"
);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}