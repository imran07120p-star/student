<?php
session_start();
include 'db.php';

$id = $_SESSION['student_id'];

/* =========================
   FILTER LOGIC
========================= */

$where = "WHERE a.student_id='$id'";

/* SUBJECT FILTER */
if (!empty($_GET['subject'])) {
    $subject = mysqli_real_escape_string($conn, $_GET['subject']);
    $where .= " AND s.subject_name='$subject'";
}

/* TIME PERIOD FILTER */
if (!empty($_GET['period'])) {

    $today = date('Y-m-d');

    if ($_GET['period'] == "this_month") {

        $start = date('Y-m-01');
        $where .= " AND a.attendance_date BETWEEN '$start' AND '$today'";

    } elseif ($_GET['period'] == "last_3_months") {

        $start = date('Y-m-d', strtotime('-3 months'));
        $where .= " AND a.attendance_date BETWEEN '$start' AND '$today'";

    } elseif ($_GET['period'] == "last_6_months") {

        $start = date('Y-m-d', strtotime('-6 months'));
        $where .= " AND a.attendance_date BETWEEN '$start' AND '$today'";
    }
}

/* SEARCH */

if (!empty($_GET['search'])) {

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $where .= " AND (

        a.attendance_date LIKE '%$search%'

        OR a.status LIKE '%$search%'

        OR s.subject_name LIKE '%$search%'

    )";
}


/* =========================
   TABLE DATA
========================= */

$q=mysqli_query($conn,"
SELECT
a.attendance_date,
a.status,
s.subject_name AS subject

FROM attendance a

LEFT JOIN subjects s
ON s.id=a.subject_id

$where

ORDER BY a.attendance_date DESC
");

$rows=[];

while($row=mysqli_fetch_assoc($q))
{
    $rows[]=$row;
}


/* =========================
SUMMARY
========================= */

$summary=mysqli_query($conn,"
SELECT

COUNT(*) total,

SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present,

SUM(CASE WHEN a.status='Absent' THEN 1 ELSE 0 END) absent

FROM attendance a

LEFT JOIN subjects s
ON s.id=a.subject_id

$where
");

$s=mysqli_fetch_assoc($summary);

$total=$s['total'] ?? 0;
$present=$s['present'] ?? 0;
$absent=$s['absent'] ?? 0;

$percentage=($total>0)?round(($present/$total)*100,2):0;

?>

<!DOCTYPE html>
<html>

<head>

<title>Attendance Details</title>

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">

<h1>Attendance Details</h1>

<div class="attendance-strip">

<div class="item">

<span class="number"><?= $total ?></span>

<span class="label">Total Classes</span>

</div>

<div class="item">

<span class="number"><?= $present ?></span>

<span class="label">Present</span>

</div>

<div class="item">

<span class="number"><?= $absent ?></span>

<span class="label">Absent</span>

</div>

<div class="item">

<span class="number"><?= $percentage ?>%</span>

<span class="label">Attendance</span>

</div>

</div>


<form method="GET">

<select name="subject">

<option value="">All Subjects</option>

<?php

$sub=mysqli_query($conn,"
SELECT DISTINCT s.subject_name
FROM attendance a
LEFT JOIN subjects s
ON s.id=a.subject_id
WHERE a.student_id='$id'
");

while($srow=mysqli_fetch_assoc($sub))
{

?>

<option
value="<?= $srow['subject_name']?>"

<?=(!empty($_GET['subject']) && $_GET['subject']==$srow['subject_name'])?"selected":""?>

>

<?= $srow['subject_name']?>

</option>

<?php } ?>

</select>


<select name="period">

<option value="">All Records</option>

<option value="this_month" <?=(!empty($_GET['period']) && $_GET['period']=="this_month")?"selected":""?>>

This Month

</option>

<option value="last_3_months" <?=(!empty($_GET['period']) && $_GET['period']=="last_3_months")?"selected":""?>>

Last 3 Months

</option>

<option value="last_6_months" <?=(!empty($_GET['period']) && $_GET['period']=="last_6_months")?"selected":""?>>

Last 6 Months

</option>

</select>


<input
type="text"
name="search"
placeholder="Search"
value="<?= $_GET['search'] ?? '' ?>"
>

<button type="submit">Filter</button>

<a href="month_attendance.php">Reset</a>

</form>


<table>

<tr>

<th>Date</th>

<th>Subject</th>

<th>Status</th>

</tr>

<?php

if(count($rows)>0){

foreach($rows as $row){

?>

<tr>

<td><?= $row['attendance_date']?></td>

<td><?= $row['subject']?></td>

<td><?= $row['status']?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="3">No Attendance Found</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>