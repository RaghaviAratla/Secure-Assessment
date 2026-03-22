<?php
include("../config/db.php");

if(isset($_POST['register'])){

$username = $_POST['username'];

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

/* Force role as student */

$role = "student";

$sql = "INSERT INTO users(username,password,role)
VALUES('$username','$password','$role')";

$conn->query($sql);

header("Location: login.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4">

<h3>Student Registration</h3>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="register" class="btn btn-success">Register</button>

</form>

</div>

</div>

</body>

</html>