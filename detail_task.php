<?php
include "db.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM tasks WHERE id = $id");
$task = mysqli_fetch_assoc($query);

if (!$task) {
    echo "Task tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <h2>PM Tool</h2>
        <a href="index.php">← Kembali</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>Detail Task</h2>

            <p><strong>Judul:</strong><br><?= htmlspecialchars($task['title']) ?></p>

            <p><strong>Assigned To:</strong><br><?= $task['assigned_to'] ?: '-' ?></p>

            <p><strong>Deadline:</strong><br><?= $task['deadline'] ?></p>

            <p><strong>Status:</strong><br>
                <span class="status <?= str_replace(' ', '_', $task['status']) ?>">
                    <?= $task['status'] ?>
                </span>
            </p>

            <p><strong>Dibuat pada:</strong><br><?= $task['created_at'] ?></p>

            <?php if (!empty($task['updated_at'])): ?>
                <p><strong>Terakhir diupdate:</strong><br><?= $task['updated_at'] ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
