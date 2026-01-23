<?php
include "db.php";

$title = $_POST['title'];
// Mengambil array email dan menggabungkannya menjadi satu string (dipisahkan koma)
$assigned_emails = $_POST['assigned_to']; 
$assigned_to_string = implode(", ", $assigned_emails); 

$description = $_POST['description'];
$deadline = $_POST['deadline'];
$status = $_POST['status'];

// Insert task (menggunakan string email yang sudah digabung)
mysqli_query($conn, "
    INSERT INTO tasks (title, assigned_to, description, deadline, status) 
    VALUES ('$title', '$assigned_to_string', '$description', '$deadline', '$status')
");

// Trigger n8n webhook 
$n8n_webhook = "https://workflows.dhomanhuri.id/webhook-test/new-task-created";

$data = [
    "title" => $title,
    "assigned_to" => $assigned_to_string, // Mengirim semua email ke n8n
    "deadline" => $deadline,
    "status" => $status
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json",
        'method'  => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
file_get_contents($n8n_webhook, false, $context);

header("Location: index.php");
exit;