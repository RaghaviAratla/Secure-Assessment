<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../index.php");
exit();
}

$msg="";

if(isset($_POST['add'])){

$exam_id=$_POST['exam_id'];
$question=$_POST['question'];
$o1=$_POST['o1'];
$o2=$_POST['o2'];
$o3=$_POST['o3'];
$o4=$_POST['o4'];
$answer=$_POST['answer'];

/* Convert answer index → actual value */
if($answer=="1") $answer=$o1;
if($answer=="2") $answer=$o2;
if($answer=="3") $answer=$o3;
if($answer=="4") $answer=$o4;

$conn->query("INSERT INTO questions(exam_id,question,option1,option2,option3,option4,answer)
VALUES('$exam_id','$question','$o1','$o2','$o3','$o4','$answer')");

$msg="Question Added Successfully!";
}

$exams=$conn->query("SELECT * FROM exams");
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Question</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef1f5;
font-family:Segoe UI;
}

.form-container{
max-width:800px;
margin:auto;
margin-top:50px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.section-title{
font-weight:600;
margin-top:15px;
}

</style>

</head>

<body>

<div class="form-container">

<h3 class="text-center mb-4">Add New Question</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<!-- Exam Selection -->
<label class="section-title">Select Exam</label>
<select name="exam_id" class="form-control mb-3" required>

<option value="">Select Exam</option>

<?php while($row=$exams->fetch_assoc()){ ?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</option>
<?php } ?>

</select>

<!-- Question -->
<label class="section-title">Question</label>
<textarea name="question" class="form-control mb-3" rows="3" required></textarea>

<!-- Options -->
<div class="row">
<div class="col-md-6">
<input name="o1" class="form-control mb-2" placeholder="Option 1" required>
<input name="o2" class="form-control mb-2" placeholder="Option 2" required>
</div>

<div class="col-md-6">
<input name="o3" class="form-control mb-2" placeholder="Option 3" required>
<input name="o4" class="form-control mb-2" placeholder="Option 4" required>
</div>
</div>

<!-- Answer -->
<label class="section-title">Correct Answer</label>
<select name="answer" class="form-control mb-3" required>
<option value="">Select Correct Option</option>
<option value="1">Option 1</option>
<option value="2">Option 2</option>
<option value="3">Option 3</option>
<option value="4">Option 4</option>
</select>

<button name="add" class="btn btn-success w-100">Add Question</button>

</form>

<br>

<a href="dashboard.php" class="btn btn-secondary w-100">Back</a>

</div>

</body>
</html>