<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: index.php");
    exit();
}

include "db.php";

$user_count = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$attendance_count = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM attendance")
);

$notice_count = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM notices")
);

$present_count = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM attendance WHERE status='Present'")
);

$absent_count = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM attendance WHERE status='Absent'")
);
$total_attendance = $present_count + $absent_count;

if($total_attendance > 0)
{
$present_percent =
round(($present_count/$total_attendance)*100);

$absent_percent =
round(($absent_count/$total_attendance)*100);
}
else
{
$present_percent = 0;
$absent_percent = 0;
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard-title">
Banaras Locomotive Works Training Management Portal
</div>
<div class="welcome-box">

<h2>
Welcome,
<?php echo $_SESSION['username']; ?>
👋
</h2>

<p>
Use the options below to manage the portal.
</p>

</div>
<div class="stats">

<div class="card">
<h2>Total Users</h2>
<h1><?php echo $user_count; ?></h1>
</div>

<div class="card">
<h2>Total Attendance</h2>
<h1><?php echo $attendance_count; ?></h1>
</div>

<div class="card">
<h2>Total Notices</h2>
<h1><?php echo $notice_count; ?></h1>
</div>



<div class="card">
<h2>Present</h2>
<h1><?php echo $present_count; ?></h1>
<p><?php echo $present_percent; ?>%</p>
</div>

<div class="card">
<h2>Absent</h2>
<h1><?php echo $absent_count; ?></h1>
<p><?php echo $absent_percent; ?>%</p>
</div>

</div>
<div class="recent-notices">

<h2>Latest Notices</h2>

<marquee
behavior="scroll"
direction="left"
scrollamount="10">

<?php

$recent = mysqli_query(
$conn,
"SELECT * FROM notices
ORDER BY id DESC
LIMIT 5"
);

while($n=mysqli_fetch_assoc($recent))
{

echo "
📢 <b>".$n['title']."</b>
 - ".$n['description']."
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
";

}

?>

</marquee>

</div>
<?php



while($n=mysqli_fetch_assoc($recent))
{

echo "<p>
📢 <b>".$n['title']."</b>
&nbsp;&nbsp; - &nbsp;&nbsp;
".$n['description']."
</p>";

}

?>

</div>
<div class="menu">

<a href="attendance.php" class="btn">
Attendance Management
</a>

<a href="notice.php" class="btn">
Notice Board
</a>

<a href="download_report.php" class="btn">
Download Report
</a>

<a href="logout.php" class="btn logout-btn">
Logout
</a>

</div>

<div class="footer">
    Designed by Aman Kumar
</div>

</body>
</html>