<?php
require_once 'connect.php';

$id = $_GET['bus_id'] ?? $_POST['bus_id'] ?? null;

if (isset($_POST['update'])) {

    $bus_id= $_POST['bus_id'];
    $seats = $_POST['seats'];

    $sql = "UPDATE exam_buses
            SET bus_id = :bus_id,
                seats = :seats
            WHERE bus_id= :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':bus_name' => $bus_name,
        ':seats' => $seats,
        ':id' => $id
        
    ]);

    echo "<script>
            window.location.href = 'index.php';
          </script>";
    exit;
}

if (!$id) {
    die("bus_id is missing.");
}

$sql = "SELECT * FROM exam_buses WHERE bus_id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$exam_buses = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exam_cities) {
    die("bus not found.");
}
?>
