<?php
require_once 'connect.php';

$sql = "SELECT * FROM exam_cities";

$stmt = $pdo->query($sql);

$exam_buses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <h1>Buses</h1>

    <form method="POST" action="add.php">

 
        <input type="text" name="bus_name" required>

        <input type="number" name="seats"  required>

        <input type ="number" name ="city_id" required>

       
        <button type="submit" name="add">Add </button>

    </form>

    <div class="container">

        <?php foreach ($exam_buses as $row): ?>

                <h2>
                    Name: <?php echo htmlspecialchars($exam_buses['row']); ?>
                </h2>


                <form method="GET" action="edit.php">

                    <input type="hidden" name="city_id"
                           value="<?php echo $city_id['city_id']; ?>">


                    <button type="submit">Edit</button>

                </form>
             </div>
        <?php endforeach; ?>

    </div>

</body>
</html>
