<?php
include("../config/db.php");

$id=$_GET['id'];

$q=$conn->query("SELECT * FROM questions WHERE id=$id");
$row=$q->fetch_assoc();

if(isset($_POST['update'])){

$question=$_POST['question'];
$o1=$_POST['o1'];
$o2=$_POST['o2'];
$o3=$_POST['o3'];
$o4=$_POST['o4'];
$ans=$_POST['answer'];

$conn->query("UPDATE questions SET

question='$question',
option1='$o1',
option2='$o2',
option3='$o3',
option4='$o4',
answer='$ans'

WHERE id=$id");

header("Location: manage_questions.php");

}
?>

<form method="POST">

<h3>Edit Question</h3>

<textarea name="question"><?php echo $row['question']; ?></textarea><br>

<input name="o1" value="<?php echo $row['option1']; ?>"><br>

<input name="o2" value="<?php echo $row['option2']; ?>"><br>

<input name="o3" value="<?php echo $row['option3']; ?>"><br>

<input name="o4" value="<?php echo $row['option4']; ?>"><br>

<input name="answer" value="<?php echo $row['answer']; ?>"><br>

<button name="update">Update</button>

</form>