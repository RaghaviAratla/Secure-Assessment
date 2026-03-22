<?php
include("../config/db.php");

$q=$conn->query("SELECT * FROM questions");
?>

<!DOCTYPE html>
<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Manage Questions</h3>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Question</th>
<th>Actions</th>

</tr>

<?php
while($row=$q->fetch_assoc()){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['question']; ?></td>

<td>

<a href="edit_question.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete_question.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>