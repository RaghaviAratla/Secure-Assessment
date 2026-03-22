<?php
session_start();
include("../config/db.php");

$error = "";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if($result->num_rows > 0){

$row = $result->fetch_assoc();

if(password_verify($password,$row['password'])){

$_SESSION['user_id'] = $row['id'];
$_SESSION['role'] = $row['role'];

if($row['role'] == "admin"){
header("Location: ../admin/dashboard.php");
}
else{
header("Location: ../student/dashboard.php");
}

exit();
}
else{
$error = "Invalid password!";
}

}
else{
$error = "User not found!";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background: linear-gradient(135deg,#4e73df,#1cc88a);
font-family:Segoe UI;
}

.login-card{
width:400px;
padding:30px;
border-radius:12px;
box-shadow:0px 8px 20px rgba(0,0,0,0.2);
background:white;
}

.title{
text-align:center;
margin-bottom:25px;
}

.form-control{
margin-bottom:15px;
}

.login-btn{
width:100%;
}

.register-link{
text-align:center;
margin-top:15px;
}

</style>

</head>

<body>

<div class="login-card">

<h3 class="title">Online Exam Login</h3>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input type="text" name="username" class="form-control" placeholder="Username" required>

<input type="password" name="password" class="form-control" placeholder="Password" required>

<button name="login" class="btn btn-primary login-btn">Login</button>

</form>

<div class="register-link">

<p>New student? <a href="register.php">Register here</a></p>

</div>

</div>

</body>

</html>