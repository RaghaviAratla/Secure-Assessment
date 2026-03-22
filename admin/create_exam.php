<?php
include("../config/db.php");
if(isset($_POST['create'])){
$title=$_POST['title'];
$conn->query("INSERT INTO exams(title) VALUES('$title')");
}
$exams=$conn->query("SELECT * FROM exams");
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h3>Create Exam</h3>
<form method="POST">
<input type="text" name="title" class="form-control mb-3" placeholder="Exam Title">
<button name="create" class="btn btn-success">Create Exam</button>
</form>
<hr>
<h4>Existing Exams</h4>

<table class="table">
<tr>
<th>ID</th>
<th>Exam</th>
<th>Action</th>
</tr>
<?php
while($row=$exams->fetch_assoc()){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td>
<a href="delete_exam.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>