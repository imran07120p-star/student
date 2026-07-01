<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <div class="container">

        <div class="title">
            STUDENT LOGIN
        </div>

<?php
if(isset($_GET['error']))
{
    echo "<div class='error'>Invalid Student ID or Password</div>";
}
?>

        <div class="login-box">

            <div class="image-section">
                <img src="https://tse4.mm.bing.net/th/id/OIP.tvxv9qF3hXWhuvFzyT_SUAHaG7?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                     alt="Student">
            </div>

            <div class="form-section">
<?php
$error = "";

if(isset($_GET['error']))
{
    $error = "Invalid Student ID or Password";
}
?>
          <form action="student_auth.php" method="POST">

                    <div class="input-box">
                        <input
                            type="text"
                            name="student_id"
                            placeholder="Student ID"
                            required>
                    </div>

                    <div class="input-box">
                        <input
                            type="password"
                            name="password"
                            placeholder="Password"
                            required>
                    </div>

                    <button type="submit" class="login-btn">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>