<?php 
include "db.php";
$tasks = mysqli_query($conn, "SELECT * FROM tasks ORDER BY deadline ASC");
?>

<link rel="stylesheet" href="/project-management/style.css">

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>PM Tool</h2>
        <a href="index.php">Menu</a>
        <a href="task.php" class="active">Daftar Task</a>
        <a href="chat_bot.php">Chatbot</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="card">
            <h3>Daftar Task</h3>

            <table class="table">
                <tr>
                    <th>Task</th>
                    <th>Assigned To</th>
                    <th>Description</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php while($t = mysqli_fetch_assoc($tasks)) { ?>
                    <tr>
                        <td><?= $t['title'] ?></td>
                        <td><?= $t['assigned_to'] ?></td>
                        <td><?= $t['description'] ?></td>
                        <td><?= $t['deadline'] ?></td>

                        <td>
                            <span class="status <?= strtolower(str_replace(' ', '_', $t['status'])) ?>">
                                <?= $t['status'] ?>
                            </span>
                        </td>

                        <td class="actions">
                            <a href="detail_task.php?id=<?= $t['id'] ?>" class="btn-detail">Detail</a>
                            <a href="update_task.php?id=<?= $t['id'] ?>" class="btn-update">Update</a>
                            <a onclick="return confirm('Yakin mau hapus?')" 
                               href="delete_task.php?id=<?= $t['id'] ?>" 
                               class="btn-delete">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </table>

        </div>
    </div>

</div>
