<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$attendance_date = date('Y-m-d');

if(isset($_POST['attendance_date'])){
    $attendance_date = $_POST['attendance_date'];
}

if(isset($_POST['save'])){

    foreach($_POST['status'] as $employee_id => $status){

        $check = $conn->query("
        SELECT id
        FROM attendance
        WHERE employee_id='$employee_id'
        AND attendance_date='$attendance_date'
        ");

        if($check->num_rows > 0){

            $conn->query("
            UPDATE attendance
            SET status='$status'
            WHERE employee_id='$employee_id'
            AND attendance_date='$attendance_date'
            ");

        }else{

            $conn->query("
            INSERT INTO attendance
            (employee_id, attendance_date, status)
            VALUES
            ('$employee_id','$attendance_date','$status')
            ");
        }
    }

    $message = "Attendance saved successfully!";
}

$employees = $conn->query("
SELECT *
FROM employees
ORDER BY full_name
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance Management</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<h2>Attendance Management</h2>

<?php if(isset($message)){ ?>
<div class="alert alert-success">
    <?php echo $message; ?>
</div>
<?php } ?>

<div class="box">

<form method="POST">

<div class="mb-3">
<label class="form-label">Attendance Date</label>

<input
type="date"
name="attendance_date"
class="form-control"
value="<?php echo $attendance_date; ?>"
required>
</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">
<tr>
<th>Employee Code</th>
<th>Name</th>
<th>Department</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php while($row = $employees->fetch_assoc()){ ?>

<?php

$currentStatus = "Present";

$att = $conn->query("
SELECT status
FROM attendance
WHERE employee_id='{$row['id']}'
AND attendance_date='$attendance_date'
");

if($att->num_rows > 0){
    $currentStatus = $att->fetch_assoc()['status'];
}

?>

<tr>

<td><?php echo htmlspecialchars($row['employee_code']); ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['department']); ?></td>

<td>

<select
name="status[<?php echo $row['id']; ?>]"
class="form-select">

<option value="Present"
<?php if($currentStatus == "Present") echo "selected"; ?>>
Present
</option>

<option value="Absent"
<?php if($currentStatus == "Absent") echo "selected"; ?>>
Absent
</option>

</select>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<button type="submit" name="save" class="btn btn-success">
Save Attendance
</button>

<a href="dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</form>

</div>

</div>

</body>
</html>