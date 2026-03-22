<?php
include("../config/db.php");

$id = $_GET['id'];

$conn->query("DELETE FROM exams WHERE id=$id");

header("Location: create_exam.php");
?>