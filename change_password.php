<?php
session_start();
include 'db.php';

$msg = "";
$class = "";

if(isset($_POST['change']))
{
    $id = $_SESSION['student_id'];

    $old = trim($_POST['old_password']);
    $new = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    $q = mysqli_query($conn,
    "SELECT password FROM students WHERE student_id='$id'");

    $row = mysqli_fetch_assoc($q);

    if(!$row)
    {
        $msg = "Student not found";
        $class = "error";
    }
    else if($old != $row['password'])
    {
        $msg = "Old Password Is Incorrect";
        $class = "error";
    }
    else if($new != $confirm)
    {
        $msg = "Passwords do not match";
        $class = "error";
    }
    else
    {
        mysqli_query($conn,
        "UPDATE students 
        SET password='$new'
        WHERE student_id='$id'");

        $msg = "Password Changed Successfully";
        $class = "success";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password</title>

<link rel="stylesheet" href="dashboard.css">
</head>

<body>

<div class="cp-wrapper">

    <?php include 'sidebar.php'; ?>

    <div class="cp-main">

        <div class="password-card">

            <h1 class="page-title">Change Password</h1>

            <form method="POST">

                <div class="input-group">
                    <label>Old Password</label>
                    <input type="password" name="old_password" required>
                </div>

                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <button type="submit" name="change" class="btn">
                    Change Password
                </button>

            </form>

            <?php if($msg!=""){ ?>
                <div class="message <?php echo $class; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>