<?php

session_start();

if(!isset($_SESSION['id'])){
header("Location: ../login.php");
exit;
}

?>

<h1>Employee Dashboard</h1>

<p>Welcome <?php echo $_SESSION['name']; ?></p>

<a href="../logout.php">Logout</a>