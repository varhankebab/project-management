<?php 
include "db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id"));
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <div class="card">
        <h3>Update Task</h3>

        <form action="" method="POST">
            <input type="text" value="<?= $data['title'] ?>" disabled>

            <select name="status">
                <option <?= $data['status']=="Pending"?"selected":"" ?>>Pending</option>
                <option <?= $data['status']=="In Progress"?"selected":"" ?>>In Progress</option>
                <option <?= $data['status']=="Done"?"selected":"" ?>>Done</option>
            </select>

            <button type="submit">Update</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $new_status = $_POST['status'];
            mysqli_query($conn, "UPDATE tasks SET status='$new_status' WHERE id=$id");
            header("Location: index.php");
        }
        ?>
    </div>
</div>
