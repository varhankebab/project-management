<!DOCTYPE html>
<html>
<head>
    <title>Chatbot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <h2>PM Tool</h2>
        <a href="index.php">Menu</a>
        <a href="task.php">Daftar Task</a>
        <a href="chat_bot.php">Chatbot</a>
    </div>

    <div class="main">
        <div class="card chatbox">
            <h3>Chatbot</h3>

            <!-- FORM CHAT -->
            <form method="POST">
                <input type="text" name="message" placeholder="Tanya tentang task..." required>
                <button type="submit">Kirim</button>
            </form>

            <!-- HASIL JAWABAN BOT -->
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                echo "<hr><strong>Bot:</strong><br>";
                include "chatbot_handler.php";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
