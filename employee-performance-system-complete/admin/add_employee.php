<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$message = "";

if(isset($_POST['save'])){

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

    $sql = "INSERT INTO employees
    (employee_code,full_name,email,phone,gender,department,designation,experience,salary,joining_date,address,status)
    VALUES
    ('$employee_code','$full_name','$email','$phone','$gender','$department','$designation','$experience','$salary','$joining_date','$address','Active')";

    if($conn->query($sql)){
        header("Location: employees.php");
        exit;
    }else{
        $message = $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Add Employee</h2>

<div class="text-danger">
<?php echo $message; ?>
</div>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Employee Code</label>
<input type="text" name="employee_code" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Full Name</label>
<input type="text" name="full_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Department</label>
<input type="text" name="department" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Designation</label>
<input type="text" name="designation" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Experience</label>
<input type="number" name="experience" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Salary</label>
<input type="number" name="salary" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Joining Date</label>
<input type="date" name="joining_date" class="form-control">
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<button class="btn btn-success" name="save">
Save Employee
</button>

<a href="employees.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>