<?php
include "db.php";

$id = $_GET['id'];

// Hapus task
mysqli_query($conn, "DELETE FROM tasks WHERE id = $id");

// Kembali ke dashboard
header("Location: index.php");
exit;
