<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

/* Dashboard Statistics */

$totalEmp = $conn->query(
"SELECT COUNT(*) total FROM employees"
)->fetch_assoc()['total'];

$activeEmp = $conn->query(
"SELECT COUNT(*) total FROM employees WHERE status='Active'"
)->fetch_assoc()['total'];

$inactiveEmp = $conn->query(
"SELECT COUNT(*) total FROM employees WHERE status='Inactive'"
)->fetch_assoc()['total'];

$totalSalary = $conn->query(
"SELECT SUM(salary) total FROM employees"
)->fetch_assoc()['total'];

/* Search */

$search = "";

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = $conn->real_escape_string($_GET['search']);

    $sql = "
    SELECT *
    FROM employees
    WHERE full_name LIKE '%$search%'
    OR department LIKE '%$search%'
    OR designation LIKE '%$search%'
    ORDER BY id DESC
    ";

}else{

    $sql = "
    SELECT *
    FROM employees
    ORDER BY id DESC
    ";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Employee Management</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.stats-card{
    border:none;
    border-radius:15px;
    color:white;
}

.page-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

.heading{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container mt-4">

<h2 class="mb-4">
Employee Management System
</h2>

<!-- Statistics -->

<div class="row mb-4">

<div class="col-md-3">
<div class="card stats-card bg-primary">
<div class="card-body">
<h6>Total Employees</h6>
<h2><?php echo $totalEmp; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stats-card bg-success">
<div class="card-body">
<h6>Active Employees</h6>
<h2><?php echo $activeEmp; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stats-card bg-danger">
<div class="card-body">
<h6>Inactive Employees</h6>
<h2><?php echo $inactiveEmp; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card stats-card bg-dark">
<div class="card-body">
<h6>Total Payroll</h6>
<h5>₹<?php echo number_format($totalSalary); ?></h5>
</div>
</div>
</div>

</div>

<!-- Search & Add -->

<div class="d-flex justify-content-between align-items-center mb-3">

<form method="GET" style="width:70%;">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Employee / Department / Designation"
value="<?php echo htmlspecialchars($search); ?>"
>

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<a href="add_employee.php" class="btn btn-success">
+ Add Employee
</a>

</div>

<!-- Employee Table -->

<div class="page-box">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Code</th>
<th>Name</th>
<th>Department</th>
<th>Designation</th>
<th>Experience</th>
<th>Salary</th>
<th>Status</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['employee_code']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['designation']; ?></td>

<td><?php echo $row['experience']; ?> Years</td>

<td>₹<?php echo number_format($row['salary']); ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['status']; ?>
</span>
</td>

<td>

<a
href="edit_employee.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete_employee.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this employee?')">
Delete
</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>
<td colspan="9" class="text-center">
No Employees Found
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

<br>

<a href="dashboard.php" class="btn btn-secondary">
← Back to Dashboard
</a>

</div>

</body>
</html>