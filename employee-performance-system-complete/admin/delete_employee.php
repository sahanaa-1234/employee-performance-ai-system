<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    $conn->query("DELETE FROM employees WHERE id=$id");
}

header("Location: employees.php");
exit;
?>