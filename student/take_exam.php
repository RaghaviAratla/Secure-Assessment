                                                                            <?php
session_start();
include("../config/db.php");

$exam = $_GET['id'];

$q = $conn->query("SELECT * FROM questions WHERE exam_id=$exam ORDER BY RAND()");

$questions = [];

while($row=$q->fetch_assoc()){
    $questions[] = $row;
}
?>
<div class="text-end mb-3">
    <span class="badge bg-danger fs-5">
        ⏱ Time Left: <span id="timer">10:00</span>
    </span>
</div>

<!DOCTYPE html>
<html>
<head>

<title>Take Exam</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.card{ max-width:700px; margin:auto; }
</style>

</head>

<body class="bg-light">

<div class="container mt-5">

<h4 class="text-center">Online Exam</h4>

<div class="card p-4">

<form id="examForm" method="POST" action="submit_exam.php">

<input type="hidden" name="exam_id" value="<?php echo $exam; ?>">

<?php foreach($questions as $index=>$q){ ?>

<div class="question" id="q<?php echo $index; ?>" style="display:<?php echo $index==0?'block':'none'; ?>">

<h5>Q<?php echo $index+1; ?>. <?php echo $q['question']; ?></h5>

<?php 
$options = [$q['option1'],$q['option2'],$q['option3'],$q['option4']];
shuffle($options);

foreach($options as $opt){
?>

<div class="form-check">
<input type="radio" class="form-check-input"
name="ans[<?php echo $q['id']; ?>]"
value="<?php echo $opt; ?>">
<label class="form-check-label"><?php echo $opt; ?></label>
</div>

<?php } ?>

</div>

<?php } ?>

<br>

<div class="text-center">

<button type="button" class="btn btn-secondary" onclick="prev()">Previous</button>

<button type="button" class="btn btn-primary" onclick="next()">Next</button>

<button type="button" class="btn btn-success" onclick="showSummary()">Submit</button>

</div>

</form>

</div>

</div>

<script>

let current = 0;
let total = <?php echo count($questions); ?>;

function showQuestion(index){
document.querySelectorAll(".question").forEach(q=>q.style.display="none");
document.getElementById("q"+index).style.display="block";
}

function next(){
if(current < total-1){
current++;
showQuestion(current);
}
}

function prev(){
if(current > 0){
current--;
showQuestion(current);
}
}

// SUMMARY

function showSummary(){

let totalQ = total;
let attempted = document.querySelectorAll("input[type=radio]:checked").length;
let missed = totalQ - attempted;

if(confirm("Attempted: "+attempted+"\nMissed: "+missed+"\n\nDo you want to submit?")){
document.getElementById("examForm").submit();
}

}

</script>
<script>

let totalTime = 600; // 10 minutes (600 seconds)

let timerDisplay = document.getElementById("timer");

let timer = setInterval(function(){

let minutes = Math.floor(totalTime / 60);
let seconds = totalTime % 60;

seconds = seconds < 10 ? "0" + seconds : seconds;

timerDisplay.innerText = minutes + ":" + seconds;

totalTime--;

if(totalTime < 0){
clearInterval(timer);

alert("⏰ Time is up! Exam will be submitted.");

document.getElementById("examForm").submit();
}

},1000);

</script>
<script>

let warningCount = 0;
let maxWarnings = 2;

let isSubmitted = false;   // ✅ prevent multiple submits
let lastTrigger = 0;       // ✅ cooldown control

function handleViolation(){

let now = Date.now();

/* Prevent multiple triggers within 2 seconds */
if(now - lastTrigger < 2000) return;

lastTrigger = now;

warningCount++;

document.getElementById("warn").innerText = warningCount;

/* Stop if already submitted */
if(isSubmitted) return;

if(warningCount <= maxWarnings){
alert("⚠ Warning! You left the exam window (" + warningCount + "/" + maxWarnings + ")");
}

if(warningCount >= maxWarnings){

isSubmitted = true;

alert("❌ Too many violations. Exam will be submitted.");

document.getElementById("examForm").submit();

}

}

/* TAB SWITCH */
document.addEventListener("visibilitychange", function(){
if(document.hidden){
handleViolation();
}
});

/* WINDOW SWITCH */
window.addEventListener("blur", function(){
handleViolation();
});

</script>
<div class="alert alert-warning text-center">
Warnings: <span id="warn">0</span> / 2
</div>



</body>
</html>