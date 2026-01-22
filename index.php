<?php include "db.php"; ?>

<link rel="stylesheet" href="/project-management/style.css">

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>PM Tool</h2>
        <a href="index.php">Menu</a>
        <a href="task.php">Daftar Task</a>
        <a href="chat_bot.php">Chatbot</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="card">
            <h3>Tambah Task</h3>

            <form action="add_task.php" method="POST">
                <input type="text" name="title" placeholder="Judul task" required>
                <input type="email" name="assigned_to" placeholder="Assign to (Email)" required>
                <input type="date" name="deadline" required>

                <select name="status">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>

                <button type="submit">Tambah</button>
            </form>
        </div>

    </div>
</div>
