<?php

session_start();
include 'includes/db.php';

$error="";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";

$result=$conn->query($sql);

if($result->num_rows>0){

$user=$result->fetch_assoc();

if(password_verify($password,$user['password'])){

$_SESSION['id']=$user['id'];
$_SESSION['name']=$user['name'];
$_SESSION['role']=$user['role'];

if($user['role']=="admin"){
header("Location: admin/dashboard.php");
}else{
header("Location: employee/dashboard.php");
}

exit;
}

}

$error="Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Employee AI System</title>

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
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#4f46e5,#06b6d4);
font-family:Arial,sans-serif;
}

.login-card{
width:450px;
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

.form-control{
height:50px;
border-radius:12px;
}

.btn-login{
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

<div class="login-card">

<div class="logo">
<i class="fas fa-chart-line"></i>
</div>

<h2 class="text-center">
Employee AI System
</h2>

<p class="text-center mb-4">
Performance Analytics Dashboard
</p>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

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
placeholder="Enter Password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-warning w-100 btn-login">

Login

</button>

</form>

<div class="footer-link">

Don't have an account?

<br><br>

<a href="register.php">
Create Account
</a>

</div>

</div>

</body>
</html>