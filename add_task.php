<?php
include "db.php";

$title = $_POST['title'];
$assigned_to = $_POST['assigned_to'];
$deadline = $_POST['deadline'];
$status = $_POST['status'];

// Insert task
mysqli_query($conn, "
    INSERT INTO tasks (title, assigned_to, deadline, status) 
    VALUES ('$title', '$assigned_to', '$deadline', '$status')
");

// Trigger n8n webhook 
$n8n_webhook = "https://workflows.dhomanhuri.id/webhook-test/new-task-created";

$data = [
    "title" => $title,
    "assigned_to" => $assigned_to,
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
