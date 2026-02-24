<?php
$servername = "localhost";
$username = "mi_user";
$password = "mi_password123";
$dbname = "mang_inasal_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "SELECT item_name, price, description FROM menu";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mang Inasal - Home of Unli Rice</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; }
        header { background: #006837; color: white; padding: 20px; text-align: center; border-bottom: 5px solid #ed1c24; }
        .menu-container { display: flex; flex-wrap: wrap; justify-content: center; padding: 20px; }
        .card { background: white; margin: 10px; padding: 20px; border-radius: 8px; width: 250px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .price { color: #ed1c24; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>
    <header><h1>MANG INASAL CLONE</h1></header>
    <div class="menu-container">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= $row['item_name'] ?></h3>
                <p><?= $row['description'] ?></p>
                <p class="price">₱<?= $row['price'] ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>