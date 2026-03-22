<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="student"){
header("Location: ../index.php");
exit();
}

$user_id = $_SESSION['user_id'];

$exams = $conn->query("SELECT * FROM exams");
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<span class="navbar-brand">Student Dashboard</span>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>
</div>
</nav>

<div class="container mt-5">

<h3 class="mb-4">Available Exams</h3>

<div class="row">

<?php
while($row=$exams->fetch_assoc()){

$exam_id=$row['id'];

$result_check=$conn->query("SELECT * FROM results WHERE user_id=$user_id AND exam_id=$exam_id");

$completed=$result_check->num_rows>0;

?>

<div class="col-md-4">

<div class="card shadow mb-4">

<div class="card-body">

<h5 class="card-title"><?php echo $row['title']; ?></h5>

<?php

if($completed){

$res=$result_check->fetch_assoc();

?>

<p class="text-success">Completed</p>

<p>Your Score: <b><?php echo $res['score']; ?></b></p>

<?php
}
else{
?>

<p class="text-primary">Available</p>

<a href="take_exam.php?id=<?php echo $exam_id; ?>" class="btn btn-success">Start Exam</a>

<?php
}
?>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>

</html>