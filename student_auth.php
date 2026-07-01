<?php

session_start();
include "db.php";

$student_id = $_POST['student_id'];
$password = $_POST['password'];

$sql = "SELECT * FROM students
        WHERE student_id='$student_id'
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1)
{
    $_SESSION['student_id'] = $student_id;
    header("Location: dashboard.php");
    exit();
}
else
{
    header("Location: index.php?error=1");
    exit();
}

?>