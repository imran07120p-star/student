<?php
session_start();
include 'db.php';

$id = $_SESSION['student_id'];

$q = mysqli_query($conn,"
SELECT * FROM students
WHERE student_id='$id'
");

$row = mysqli_fetch_assoc($q);

$att = mysqli_query($conn,"
SELECT
COUNT(*) AS total_classes,
SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS attended
FROM attendance
WHERE student_id='$id'
");

$a = mysqli_fetch_assoc($att);

$total = $a['total_classes'];
$attended = $a['attended'];
$absent = $total - $attended;

if($total > 0){
    $percent = round(($attended/$total)*100,2);
}else{
    $percent = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">

    <h1>Dashboard</h1>

    <div class="profile-card">
        <h2><?php echo $row['name']; ?></h2>
        <p><b>ID:</b> <?php echo $row['student_id']; ?></p>
        <p><b>Department:</b> <?php echo $row['department']; ?></p>
    </div>

    <div class="attendance-strip">

        <div class="item">
            <span class="number"><?php echo $total; ?></span>
            <span class="label">Total Classes</span>
        </div>

        <div class="item">
            <span class="number"><?php echo $attended; ?></span>
            <span class="label">Attended</span>
        </div>

        <div class="item">
            <span class="number"><?php echo $absent; ?></span>
            <span class="label">Absent</span>
        </div>

        <div class="item">
            <span class="number"><?php echo $percent; ?>%</span>
            <span class="label">Attendance</span>
        </div>

    </div>

</div>

</body>
</html>