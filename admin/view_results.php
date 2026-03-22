<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../index.php");
exit();
}

$sql = "SELECT users.username, exams.title, results.score
        FROM results
        JOIN users ON results.user_id = users.id
        JOIN exams ON results.exam_id = exams.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>View Results</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">Exam Results</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Student Name</th>
<th>Exam</th>
<th>Score</th>

</tr>

</thead>

<tbody>

<?php

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['score']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="dashboard.php" class="btn btn-primary">Back</a>

</div>

</body>

</html>