<?php include "db.php"; ?>

<link rel="stylesheet" href="/project-management/style.css">

<div class="wrapper">
    <div class="sidebar">
        <h2>PM Tool</h2>
        <a href="index.php">Menu</a>
        <a href="task.php">Daftar Task</a>
        <a href="chat_bot.php">Chatbot</a>
    </div>

    <div class="main">
        <div class="card">
            <h3>Tambah Task</h3>

            <form action="add_task.php" method="POST">
                <input type="text" name="title" placeholder="Judul task" required>
                
                <div id="email-container">
                    <div class="email-input-group" style="display: flex; gap: 5px; margin-bottom: 10px;">
                        <input type="email" name="assigned_to[]" placeholder="Assign to (Email)" required style="flex: 1;">
                        <button type="button" onclick="addEmailField()" style="background: #89a58f; color: white; border: none; padding: 5px 10px; cursor: pointer;">+</button>
                    </div>
                </div>

                <textarea name="description" placeholder="Description" required></textarea>
                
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

<script>
function addEmailField() {
    const container = document.getElementById('email-container');
    const div = document.createElement('div');
    div.className = 'email-input-group';
    div.style = "display: flex; gap: 5px; margin-bottom: 10px;";
    
    div.innerHTML = `
        <input type="email" name="assigned_to[]" placeholder="Assign to (Email)" required style="flex: 1;">
        <button type="button" onclick="this.parentElement.remove()" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer;">-</button>
    `;
    container.appendChild(div);
}
</script>