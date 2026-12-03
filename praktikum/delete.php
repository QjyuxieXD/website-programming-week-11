
<?php
require "database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

$id = $_POST["id"] ?? "";

if (!ctype_digit($id) || (int) $id < 1) {
    http_response_code(400);
    exit("ID tidak valid.");
}

$sql = "DELETE FROM posts WHERE id = :id";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    "id" => (int) $id,
]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}

header("Location: index.php?status=deleted");
exit;
