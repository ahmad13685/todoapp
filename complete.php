<?php

include "conn.php";

$id = $_POST['id'];
$status = $_POST['status'];

echo $status;

$query = "UPDATE tasks SET status='$status' WHERE id='$id'";

mysqli_query($conn, $query);

header("Location:index.php");

?>