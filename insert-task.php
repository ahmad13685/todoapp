<?php

include "conn.php";

if(isset($_POST['title']) && isset($_POST['due_date']))
{
    $title = $_POST['title'];
    $due_date = $_POST['due_date'];

    $query = "INSERT INTO tasks(title,due_date,status)
              VALUES('$title','$due_date','pending')";

    if(mysqli_query($conn,$query))
    {
        header("Location:index.php");
        exit;
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>