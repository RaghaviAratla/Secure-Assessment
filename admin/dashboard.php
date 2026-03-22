<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../index.php");
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background:#eef1f5;
font-family:Segoe UI;
}

.header{
background:#1f2937;
color:white;
padding:15px;
font-size:22px;
text-align:center;
}

.card-box{
border:none;
border-radius:12px;
transition:0.3s;
}

.card-box:hover{
transform:translateY(-5px);
box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.icon{
font-size:30px;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="header">
Admin Panel - Online Examination System
</div>

<div class="container mt-5">

<div class="row g-4">

<!-- Create Exam -->
<div class="col-md-3">
<div class="card text-center card-box p-3">
<i class="fas fa-file-circle-plus icon text-primary"></i>
<h5>Create Exam</h5>
<a href="create_exam.php" class="btn btn-primary mt-2">Open</a>
</div>
</div>

<!-- Add Question -->
<div class="col-md-3">
<div class="card text-center card-box p-3">
<i class="fas fa-plus-circle icon text-success"></i>
<h5>Add Question</h5>
<a href="add_question.php" class="btn btn-success mt-2">Open</a>
</div>
</div>

<!-- Manage Questions -->
<div class="col-md-3">
<div class="card text-center card-box p-3">
<i class="fas fa-edit icon text-warning"></i>
<h5>Manage Questions</h5>
<a href="manage_questions.php" class="btn btn-warning mt-2">Open</a>
</div>
</div>

<!-- Results -->
<div class="col-md-3">
<div class="card text-center card-box p-3">
<i class="fas fa-chart-bar icon text-info"></i>
<h5>View Results</h5>
<a href="view_results.php" class="btn btn-info mt-2">Open</a>
</div>
</div>

</div>

<div class="text-center mt-5">
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>
</div>

</div>

</body>
</html>