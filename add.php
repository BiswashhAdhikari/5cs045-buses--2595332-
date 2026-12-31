<?php
require_once 'connect.php';

if (isset($_POST['add'])) {

    $bus_name = $_POST['bus_name'];
    $seats = $_POST['seats'];


    $sql = "INSERT INTO bus_name (bus_name, seats)
            VALUES (:bus_name, :seats)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':bus_name' => $bus_name,
        ':seats' => $seats
    ]);

    echo "<script>window.location.href='index.php';</script>";
    exit();
}
?>


















