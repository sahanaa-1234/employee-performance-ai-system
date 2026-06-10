<?php

include 'includes/db.php';

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users(name,email,password,role)
            VALUES('$name','$email','$password','$role')";

    if($conn->query($sql)){
        $message = "Registration Successful!";
    }else{
        $message = "Error : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Account</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#4f46e5,#06b6d4);
font-family:Arial,sans-serif;
padding:20px;
}

.register-card{
width:550px;
padding:35px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(15px);
border-radius:20px;
box-shadow:0 8px 30px rgba(0,0,0,0.3);
color:white;
}

.logo{
font-size:60px;
text-align:center;
margin-bottom:10px;
}

.form-control,
.form-select{
height:50px;
border-radius:12px;
}

.btn-register{
height:50px;
font-size:18px;
font-weight:bold;
border-radius:12px;
}

.footer-link{
text-align:center;
margin-top:15px;
}

.footer-link a{
color:white;
text-decoration:none;
font-weight:bold;
}

.footer-link a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="register-card">

<div class="logo">
<i class="fas fa-users"></i>
</div>

<h2 class="text-center">
Employee AI System
</h2>

<p class="text-center mb-4">
Create Your Account
</p>

<?php if($message!=""){ ?>

<div class="alert alert-info">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Full Name"
required>

</div>

<div class="mb-3">

<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Email"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Create Password"
required>

</div>

<div class="mb-3">

<label>Role</label>

<select name="role" class="form-select">

<option value="employee">
Employee
</option>

<option value="admin">
Admin
</option>

</select>

</div>

<button
type="submit"
name="register"
class="btn btn-warning w-100 btn-register">

Create Account

</button>

</form>

<div class="footer-link">

Already have an account?

<br><br>

<a href="login.php">
Login Here
</a>

</div>

</div>

</body>
</html>