<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$id = (int)$_GET['id'];

$conn->query("
DELETE FROM tasks
WHERE id=$id
");

header("Location: tasks.php");
exit;
?>