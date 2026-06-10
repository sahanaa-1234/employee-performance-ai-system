<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

/* Statistics */

$totalTasks = $conn->query(
"SELECT COUNT(*) total FROM tasks"
)->fetch_assoc()['total'];

$completedTasks = $conn->query(
"SELECT COUNT(*) total FROM tasks WHERE status='Completed'"
)->fetch_assoc()['total'];

$pendingTasks = $conn->query(
"SELECT COUNT(*) total FROM tasks WHERE status='Pending'"
)->fetch_assoc()['total'];

/* Task List */

$tasks = $conn->query("
SELECT
tasks.*,
employees.full_name
FROM tasks
LEFT JOIN employees
ON tasks.employee_id = employees.id
ORDER BY tasks.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Task Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.card-box{
    border-radius:15px;
    color:white;
    padding:20px;
}

.table-box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<h2>Task Management</h2>

<div class="row mb-4">

<div class="col-md-4">
<div class="card-box bg-primary">
<h6>Total Tasks</h6>
<h2><?php echo $totalTasks; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box bg-success">
<h6>Completed Tasks</h6>
<h2><?php echo $completedTasks; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box bg-warning">
<h6>Pending Tasks</h6>
<h2><?php echo $pendingTasks; ?></h2>
</div>
</div>

</div>

<a href="add_task.php" class="btn btn-success">
+ Assign Task
</a>

<div class="table-box">

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>Employee</th>
<th>Task</th>
<th>Description</th>
<th>Deadline</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($row = $tasks->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['task_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['deadline']; ?></td>

<td>

<?php if($row['status']=="Completed"){ ?>

<span class="badge bg-success">
Completed
</span>

<?php } else { ?>

<span class="badge bg-warning">
Pending
</span>

<?php } ?>

</td>

<td>

<a
href="edit_task.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete_task.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Task?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<br>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</div>

</body>
</html>