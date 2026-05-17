<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>🌿 Update Growth Stage</h2>

<form method="POST">
    <input name="crop" placeholder="Enter Crop Name" required><br><br>

    <select name="stage">
        <option>Seed</option>
        <option>Vegetative</option>
        <option>Flowering</option>
        <option>Harvest</option>
    </select><br><br>

    <button>Update</button>
</form>

<?php
$conn = new mysqli("localhost", "root", "", "farm_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $crop = strtolower($_POST["crop"]);
    $stage = $_POST["stage"];

    if ($stage == "Seed") {
        $ideas = "🌱 Use good seeds, maintain moisture";
    } elseif ($stage == "Vegetative") {
        $ideas = "🌿 Apply fertilizers, control weeds";
    } elseif ($stage == "Flowering") {
        $ideas = "🌸 Maintain irrigation, avoid stress";
    } elseif ($stage == "Harvest") {
        $ideas = "🌾 Harvest properly, store safely";
    }

    $stmt = $conn->prepare("UPDATE crops SET growth_stage=?, ideas=? WHERE crop_name=?");
    $stmt->bind_param("sss", $stage, $ideas, $crop);
    $stmt->execute();

    echo "<p>✅ Updated!</p>";

    echo "<div class='card'>
            <h3>🌾 " . strtoupper($crop) . "</h3>
            <p>🌿 Stage: <b>$stage</b></p>
            <p>💡 $ideas</p>
          </div>";
}
?>

<br>
<a href="index.html" class="link-btn">⬅ Back</a>

</div>

</body>
</html>