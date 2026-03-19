<?php
session_start();
include 'db_connect.php';

$user = $_SESSION['user'] ?? "Guest";

if(isset($_POST['checkin'])){
    $sql = "UPDATE users SET points = points + 10 WHERE username='$user'";
    $conn->query($sql);
}

$result = $conn->query("SELECT points FROM users WHERE username='$user'");
$row = $result->fetch_assoc();
$points = $row['points'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Rewards</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<div class="logo">
<div class="logo-box">W</div>
<strong>Rewards System</strong>
</div>
</header>

<div class="container">

<div class="card">
<h3>Your Points: <?php echo $points; ?></h3>

<form method="POST">
<input type="submit" name="checkin" value="Check-in (+10 points)" class="btn">
</form>

</div>

<div class="card">
<h3>Rewards</h3>
<ul>
<li>50 pts – Free Coffee ☕</li>
<li>100 pts – Meal Voucher 🍔</li>
<li>200 pts – Book Voucher 📚</li>
</ul>
</div>

</div>

<footer>
<a href="index.html">Home</a>
</footer>

</body>
</html>