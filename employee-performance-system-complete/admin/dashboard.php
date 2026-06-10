<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$name = $_SESSION['name'] ?? 'Admin';

/* Employee Statistics */

$totalEmployees = $conn->query(
    "SELECT COUNT(*) AS total FROM employees"
)->fetch_assoc()['total'] ?? 0;

$activeEmployees = $conn->query(
    "SELECT COUNT(*) AS total FROM employees WHERE status='Active'"
)->fetch_assoc()['total'] ?? 0;

/* Attendance Statistics */

$totalPresent = 0;
$totalAbsent = 0;

$attendanceTable = $conn->query("SHOW TABLES LIKE 'attendance'");

if ($attendanceTable && $attendanceTable->num_rows > 0) {

    $totalPresent = $conn->query("
        SELECT COUNT(*) AS total
        FROM attendance
        WHERE attendance_date = CURDATE()
        AND status='Present'
    ")->fetch_assoc()['total'] ?? 0;

    $totalAbsent = $conn->query("
        SELECT COUNT(*) AS total
        FROM attendance
        WHERE attendance_date = CURDATE()
        AND status='Absent'
    ")->fetch_assoc()['total'] ?? 0;
}

/* Department Statistics */

$departments = $conn->query("
    SELECT department, COUNT(*) AS total
    FROM employees
    GROUP BY department
");

/* Top Salary */

$topSalary = $conn->query("
    SELECT full_name, designation, salary
    FROM employees
    ORDER BY salary DESC
    LIMIT 5
");

/* Recent Joiners */

$recent = $conn->query("
    SELECT full_name, designation, joining_date
    FROM employees
    ORDER BY joining_date DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
    font-family:Arial,sans-serif;
}

.sidebar{
    height:100vh;
    width:250px;
    position:fixed;
    left:0;
    top:0;
    background:#1e293b;
    color:white;
}

.sidebar h3{
    padding:20px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar a{
    display:block;
    padding:15px;
    color:white;
    text-decoration:none;
}

.sidebar a:hover{
    background:#334155;
}

.main{
    margin-left:250px;
    padding:25px;
}

.card-box{
    border-radius:15px;
    padding:20px;
    color:white;
    margin-bottom:20px;
}

.bg1{
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
}

.bg2{
    background:linear-gradient(135deg,#16a34a,#22c55e);
}

.bg3{
    background:linear-gradient(135deg,#ea580c,#f97316);
}

.bg4{
    background:linear-gradient(135deg,#dc2626,#ef4444);
}

.table-card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    margin-top:20px;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>Employee AI</h3>

<a href="dashboard.php">Dashboard</a>
<a href="employees.php">Employees</a>
<a href="attendance.php">Attendance</a>
<a href="tasks.php">Tasks</a>
<a href="prediction.php">AI Prediction</a>
<a href="../logout.php">Logout</a>

</div>

<div class="main">

<h2>
Welcome, <?php echo htmlspecialchars($name); ?> 👋
</h2>

<p class="text-muted">
Employee Performance & Analytics System
</p>

<div class="row">

<div class="col-md-3">
<div class="card-box bg1">
<h6>Total Employees</h6>
<h2><?php echo $totalEmployees; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg2">
<h6>Active Employees</h6>
<h2><?php echo $activeEmployees; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg3">
<h6>Present Today</h6>
<h2><?php echo $totalPresent; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg4">
<h6>Absent Today</h6>
<h2><?php echo $totalAbsent; ?></h2>
</div>
</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="table-card">

<h4>Department Statistics</h4>

<table class="table table-striped">

<tr>
<th>Department</th>
<th>Employees</th>
</tr>

<?php
if($departments && $departments->num_rows > 0){
while($row = $departments->fetch_assoc()){
?>
<tr>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo $row['total']; ?></td>
</tr>
<?php
}
}
?>

</table>

</div>

</div>

<div class="col-md-6">

<div class="table-card">

<h4>Top 5 Highest Paid Employees</h4>

<table class="table table-striped">

<tr>
<th>Name</th>
<th>Designation</th>
<th>Salary</th>
</tr>

<?php
if($topSalary && $topSalary->num_rows > 0){
while($row = $topSalary->fetch_assoc()){
?>
<tr>
<td><?php echo htmlspecialchars($row['full_name']); ?></td>
<td><?php echo htmlspecialchars($row['designation']); ?></td>
<td>₹<?php echo number_format($row['salary']); ?></td>
</tr>
<?php
}
}
?>

</table>

</div>

</div>

</div>

<div class="table-card">

<h4>Recent Joiners</h4>

<table class="table table-bordered">

<tr>
<th>Name</th>
<th>Designation</th>
<th>Joining Date</th>
</tr>

<?php
if($recent && $recent->num_rows > 0){
while($row = $recent->fetch_assoc()){
?>
<tr>
<td><?php echo htmlspecialchars($row['full_name']); ?></td>
<td><?php echo htmlspecialchars($row['designation']); ?></td>
<td><?php echo $row['joining_date']; ?></td>
</tr>
<?php
}
}
?>

</table>

</div>

</div>

</body>
</html>