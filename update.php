<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container {
            width: 70%;
            margin: 20px auto;
        }

        .head {
            height: 180px;
            background-image: url('1.webp');
            background-size: cover;
            background-position: center;
            border-radius: 20px;
            overflow: hidden;
        }

        .task-form {
            background: white;
            margin-top: 30px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border: 2px solid green;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: black;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: green;
        }

        .overlay {
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .add-btn a {
            text-decoration: none;
            background: black;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
        }

        .add-btn {
            margin-bottom: 50px;
            text-align: end;
            margin-top: 50px;
        }
    </style>
</head>

<body>
    <?php
    include "conn.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM tasks WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result);

    ?>

    <div class="container">

        <div class="head">
            <div class="overlay">
                <h1>Update Task</h1>
                <p>Update your task here</p>
            </div>
        </div>

        <div class="task-form">
            <form action="edit.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <div class="form-group">
                    <label>Task Title</label>
                    <input type="text"
                        name="title"
                        value="<?php echo $row['title']; ?>"
                        required>


                </div>

                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date"
                        name="due_date"
                        value="<?php echo $row['due_date']; ?>"
                        required>
                </div>

                <button type="submit" class="submit-btn">
                    Update Task
                </button>
            </form>
            <div class="add-btn">
                <a href="index.php">Back</a>
            </div>
        </div>

    </div>
</body>

</html>