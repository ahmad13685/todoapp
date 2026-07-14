<?php

include "conn.php";

$id = $_POST['id'];
$title = $_POST['title'];
$due_date = $_POST['due_date'];

$sql = "UPDATE tasks
        SET title='$title',
            due_date='$due_date'
        WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location:index.php");
exit;

?>