<?php
include "conn.php";
$user_id = $_GET['id'];
$query = "DELETE FROM tasks
WHERE id = {$user_id}";
$result = mysqli_query($conn , $query) or die("query unsucessfull");
header("Location: http://localhost/todoapp/index.php");
mysqli_close($conn);
?>
