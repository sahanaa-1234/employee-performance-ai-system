<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$employees = $conn->query("
SELECT id, full_name
FROM employees
ORDER BY full_name
");

if(isset($_POST['save'])){

    $employee_id = $_POST['employee_id'];
    $task_name = $_POST['task_name'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $sql = "
    INSERT INTO tasks
    (employee_id, task_name, description, deadline, status)
    VALUES
    ('$employee_id','$task_name','$description','$deadline','$status')
    ";

    if($conn->query($sql)){
        header("Location: tasks.php");
        exit;
    }else{
        $error = $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Assign Task</title>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f7fc;
}
.form-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}
</style>

</head>
<body>

<div class="container mt-4">

<h2>Assign New Task</h2>

<div class="form-box">

<?php if(isset($error)){ ?>
<div class="alert alert-danger">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Employee</label>
<select name="employee_id" class="form-select" required>

<option value="">Select Employee</option>

<?php while($emp = $employees->fetch_assoc()){ ?>

<option value="<?php echo $emp['id']; ?>">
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
required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea
name="description"
class="form-control"
rows="4"></textarea>
</div>

<div class="mb-3">
<label>Deadline</label>
<input
type="date"
name="deadline"
class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-select">

<option value="Pending">
Pending
</option>

<option value="Completed">
Completed
</option>

</select>
</div>

<button type="submit" name="save" class="btn btn-success">
Assign Task
</button>

<a href="tasks.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>