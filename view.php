<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>📊 Crop History</h2>

<?php
$conn = new mysqli("localhost", "root", "", "farm_db");
$result = $conn->query("SELECT * FROM crops");
?>

<?php while($row = $result->fetch_assoc()) { ?>

<div class="card">
    <h3>🌾 <?= strtoupper($row["crop_name"]) ?></h3>

    <p>📌 Rotation: <?= $row["previous_crop1"] ?> → <?= $row["previous_crop2"] ?></p>

    <p>🌿 Stage: <?= $row["growth_stage"] ?></p>

    <p>💡 Ideas:</p>
    <div><?= $row["ideas"] ?></div>

    <p>📅 <?= $row["created_at"] ?></p>
</div>

<?php } ?>

<br>
<a href="index.html" class="link-btn">⬅ Back</a>

</div>

</body>
</html>