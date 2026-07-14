<!DOCTYPE html>
<html>

<head>
    <title>To Do App</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php

    include "conn.php";

    if (isset($_GET['filter'])) {
        $filter = $_GET['filter'];

        if ($filter == "today") {
            $query = "SELECT * FROM tasks
                  WHERE due_date = CURDATE()
                  AND status='pending'";
        } elseif ($filter == "pending") {
            $query = "SELECT * FROM tasks
                  WHERE status='pending'";
        } elseif ($filter == "overdue") {
            $query = "SELECT * FROM tasks
                  WHERE due_date < CURDATE()
                  AND status='pending'";
        } else {
            $query = "SELECT * FROM tasks";
        }
    } else {
        $query = "SELECT * FROM tasks WHERE status='pending'";
    }

    $result = mysqli_query($conn, $query);
    ?>

    <div class="container">
        <!-- Header -->
        <div class="head">
            <div class="overlay">
                <h1>To Do App</h1>
                <p>Stay organized and productive</p>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="filters">
            <a href="index.php?filter=today">Today</a>
            <a href="index.php?filter=pending">Pending</a>
            <a href="index.php?filter=overdue">Overdue</a>
        </div>

        <!-- Add Task Button -->
        <div class="task-header">
            <h1 class="task">Tasks</h1>

            <div class="add-btn">
                <a href="add-task.php">+ Add Task</a>
            </div>
        </div>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <!-- Task Card -->
             <div class="task-card">

    <div class="task-top">

        <form action="complete.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <input type="hidden" name="status" value="completed">

    <input type="checkbox" onchange="this.form.submit()">

</form>

        <h4><?php echo $row['title']; ?></h4>

    </div>

    <div class="date">
        <?php echo $row['due_date']; ?>
    </div>

    <div class="status">
        <?php echo ucfirst($row['status']); ?>
    </div>

    <div class="actions">
        <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>" >Delete</a>
    </div>

</div>
<?php
        }
        ?>
    </div>
<h2 class="completed-heading">Completed</h2>
<?php

$query = "SELECT * FROM tasks WHERE status='completed'";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="task-card completed">

    <div class="task-top">

        <form action="complete.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <input type="hidden" name="status" value="pending">

    <input type="checkbox" checked onchange="this.form.submit()">

</form>

        <h4><?php echo $row['title']; ?></h4>

    </div>

    <div class="date">
        <?php echo $row['due_date']; ?>
    </div>

    <div class="status">
        <?php echo ucfirst($row['status']); ?>
    </div>

    <div class="actions">
       <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>" >Delete</a>
    </div>

</div>

<?php
}
?>
</body>

</html>