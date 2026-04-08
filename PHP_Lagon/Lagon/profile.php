<?php
$conn = mysqli_connect("localhost", "root", "", "lab_db");
$id = $_GET['id']; // Directly taking input from URL

// VULNERABLE QUERY
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

echo "<h1>User Profile</h1>";
echo "Username: " . $row['username'] . "<br>";
echo "Bio: " . $row['bio'];
?>