<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

if(!isset($_GET['id'])){
    header("Location: employees.php");
    exit;
}

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM employees WHERE id=$id");

if($result->num_rows == 0){
    header("Location: employees.php");
    exit;
}

$employee = $result->fetch_assoc();

if(isset($_POST['update'])){

    $employee_code = $_POST['employee_code'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $experience = $_POST['experience'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    $sql = "
    UPDATE employees SET

    employee_code='$employee_code',
    full_name='$full_name',
    email='$email',
    phone='$phone',
    gender='$gender',
    department='$department',
    designation='$designation',
    experience='$experience',
    salary='$salary',
    joining_date='$joining_date',
    address='$address',
    status='$status'

    WHERE id=$id
    ";

    if($conn->query($sql)){
        header("Location: employees.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Edit Employee</h2>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Employee Code</label>
<input type="text" name="employee_code" class="form-control"
value="<?php echo $employee['employee_code']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Full Name</label>
<input type="text" name="full_name" class="form-control"
value="<?php echo $employee['full_name']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $employee['email']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?php echo $employee['phone']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option <?php if($employee['gender']=="Male") echo "selected"; ?>>Male</option>
<option <?php if($employee['gender']=="Female") echo "selected"; ?>>Female</option>
<option <?php if($employee['gender']=="Other") echo "selected"; ?>>Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Department</label>
<input type="text" name="department" class="form-control"
value="<?php echo $employee['department']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Designation</label>
<input type="text" name="designation" class="form-control"
value="<?php echo $employee['designation']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Experience</label>
<input type="number" name="experience" class="form-control"
value="<?php echo $employee['experience']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Salary</label>
<input type="number" name="salary" class="form-control"
value="<?php echo $employee['salary']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Joining Date</label>
<input type="date" name="joining_date" class="form-control"
value="<?php echo $employee['joining_date']; ?>">
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control"><?php echo $employee['address']; ?></textarea>
</div>

<div class="col-md-6 mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="Active" <?php if($employee['status']=="Active") echo "selected"; ?>>Active</option>
<option value="Inactive" <?php if($employee['status']=="Inactive") echo "selected"; ?>>Inactive</option>
</select>
</div>

</div>

<button type="submit" name="update" class="btn btn-primary">
Update Employee
</button>

<a href="employees.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>