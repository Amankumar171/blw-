<?php

session_start();

if(!isset($_SESSION['username']))
{
header("Location: index.php");
exit();
}

include "db.php";

$id=$_GET['id'];

$result=mysqli_query(
$conn,
"SELECT * FROM attendance WHERE id=$id"
);

$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$name=$_POST['name'];
$date=$_POST['date'];
$status=$_POST['status'];

mysqli_query(
$conn,
"UPDATE attendance
SET
name='$name',
date='$date',
status='$status'
WHERE id=$id"
);

header("Location: attendance.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>
<title>Edit Attendance</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Edit Attendance</h1>

<form method="post" class="page-form">

<input
type="text"
name="name"
value="<?php echo $row['name']; ?>">

<br><br>

<input
type="date"
name="date"
value="<?php echo $row['date']; ?>">

<br><br>

<select name="status">

<option
<?php if($row['status']=="Present") echo "selected"; ?>>
Present
</option>

<option
<?php if($row['status']=="Absent") echo "selected"; ?>>
Absent
</option>

</select>

<br><br>

<button
type="submit"
name="update">
Update Attendance
</button>

</form>

<div class="footer">
    Designed by Aman Kumar
</div>

</body>
</html>