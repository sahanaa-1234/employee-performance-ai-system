<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$id = (int)$_GET['id'];

$task = $conn->query("
SELECT *
FROM tasks
WHERE id=$id
")->fetch_assoc();

$employees = $conn->query("
SELECT id, full_name
FROM employees
ORDER BY full_name
");

if(isset($_POST['update'])){

    $employee_id = $_POST['employee_id'];
    $task_name = $_POST['task_name'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $conn->query("
    UPDATE tasks SET

    employee_id='$employee_id',
    task_name='$task_name',
    description='$description',
    deadline='$deadline',
    status='$status'

    WHERE id=$id
    ");

    header("Location: tasks.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Task</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Edit Task</h2>

<form method="POST">

<div class="mb-3">
<label>Employee</label>

<select name="employee_id" class="form-select">

<?php while($emp = $employees->fetch_assoc()){ ?>

<option
value="<?php echo $emp['id']; ?>"
<?php if($emp['id']==$task['employee_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($emp['full_name']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">
<label>Task Name</label>
<input
type="text"
name="task_name"
class="form-control"
value="<?php echo htmlspecialchars($task['task_name']); ?>">
</div>

<div class="mb-3">
<label>Description</label>
<textarea
name="description"
class="form-control"><?php echo htmlspecialchars($task['description']); ?></textarea>
</div>

<div class="mb-3">
<label>Deadline</label>
<input
type="date"
name="deadline"
class="form-control"
value="<?php echo $task['deadline']; ?>">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-select">

<option value="Pending"
<?php if($task['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Completed"
<?php if($task['status']=="Completed") echo "selected"; ?>>
Completed
</option>

</select>

</div>

<button name="update" class="btn btn-primary">
Update Task
</button>

<a href="tasks.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>