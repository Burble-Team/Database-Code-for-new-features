<?php
include 'db_connect.php';

$sql = "SELECT * FROM clubs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Campus Clubs</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<div class="logo">
<div class="logo-box">W</div>
<strong>Campus Clubs</strong>
</div>
</header>

<div class="container">

<?php
while($row = $result->fetch_assoc()){
    echo "<div class='card'>
    <h3>".$row['club_name']."</h3>
    <p>".$row['description']."</p>
    <p>Contact: ".$row['email']."</p>
    </div>";
}
?>

</div>

<footer>
<a href='index.html'>Home</a>
</footer>

</body>
</html>