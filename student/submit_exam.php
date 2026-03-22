<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: ../index.php");
exit();
}

$exam = $_POST['exam_id'];
$user = $_SESSION['user_id'];

$score = 0;

/* TOTAL QUESTIONS */
$qTotal = $conn->query("SELECT COUNT(*) as t FROM questions WHERE exam_id=$exam");
$total = $qTotal->fetch_assoc()['t'];

/* CALCULATE SCORE */
if(isset($_POST['ans'])){
foreach($_POST['ans'] as $qid=>$ans){

$q = $conn->query("SELECT answer FROM questions WHERE id=$qid");
$row = $q->fetch_assoc();

if($row['answer'] == $ans){
$score++;
}

}
}

/* ATTEMPTED & MISSED */
$attempted = isset($_POST['ans']) ? count($_POST['ans']) : 0;
$missed = $total - $attempted;
$wrong = $attempted - $score;

/* PERCENTAGE */
$percentage = ($total > 0) ? ($score/$total)*100 : 0;

/* SAVE RESULT */
$conn->query("INSERT INTO results(user_id,exam_id,score)
VALUES('$user','$exam','$score')");

/* PERFORMANCE MESSAGE */
if($percentage >= 80){
$performance = "Excellent 🎉";
$message = "Outstanding performance! Keep it up.";
}
elseif($percentage >= 60){
$performance = "Good 👍";
$message = "Great job! You're doing well.";
}
elseif($percentage >= 40){
$performance = "Average 🙂";
$message = "Not bad! Practice more.";
}
else{
$performance = "Needs Improvement 📚";
$message = "Keep practicing and try again.";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Exam Result</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

    .chart-container{
width:250px;
height:250px;
margin:20px auto;
}

body{
background:#f4f6f9;
font-family:Segoe UI;
}

.result-card{
max-width:700px;
margin:auto;
margin-top:40px;
padding:25px;
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,0.1);
background:white;
text-align:center;
}

</style>

</head>

<body>

<div class="result-card">

<h2 class="text-success">🎉 Exam Submitted Successfully!</h2>

<hr>

<h4>Total Questions: <?php echo $total; ?></h4>
<h4>Attempted: <?php echo $attempted; ?></h4>
<h4>Missed: <?php echo $missed; ?></h4>

<br>

<h2>Score: <?php echo $score." / ".$total; ?></h2>

<h4>Percentage: <?php echo round($percentage); ?>%</h4>

<br>

<h3><?php echo $performance; ?></h3>
<p class="lead"><?php echo $message; ?></p>

<hr>

<div class="chart-container">
<canvas id="resultChart"></canvas>
</div>

<br>

<a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>

</div>

<script>

let correct = <?php echo $score; ?>;
let wrong = <?php echo $wrong; ?>;
let missed = <?php echo $missed; ?>;

new Chart(document.getElementById("resultChart"), {
type: 'doughnut',
data: {
labels: ['Correct', 'Wrong', 'Missed'],
datasets: [{
data: [correct, wrong, missed]
}]
},
options: {
responsive: true,
maintainAspectRatio: false
}

});

</script>
session_destroy();

</body>

</html>