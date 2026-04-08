<?php
$conn = mysqli_connect("localhost", "root", "", "lab_db");

if(isset($_POST['submit'])) {
$comment = $_POST['comment'];
// VULNERABLE: Saving raw input to DB
mysqli_query($conn, "UPDATE users SET bio = '$comment' WHERE username = 'alice'");
}

$result = mysqli_query($conn, "SELECT bio FROM users WHERE username = 'alice'");
$row = mysqli_fetch_assoc($result);
?>

<form method="POST">
<textarea name="comment"></textarea><br>
<input type="submit" name="submit" value="Update Alice's Bio">
</form>

<h3>Alice's Bio :</h3>
<div><?php echo $row['bio']; ?></div>