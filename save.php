<?php
$conn = new mysqli("localhost", "root", "", "farm_db");

$data = json_decode(file_get_contents("php://input"), true);

$crop1 = $data["crop1"];
$crop2 = $data["crop2"];
$crop = $data["crop"];
$ideas = $data["ideas"];
$stage = "Seed";

$stmt = $conn->prepare("INSERT INTO crops 
(previous_crop1, previous_crop2, crop_name, ideas, growth_stage)
VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param("sssss", $crop1, $crop2, $crop, $ideas, $stage);
$stmt->execute();
?>