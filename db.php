<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "attendance_project"
);

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

?>