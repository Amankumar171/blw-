<?php

session_start();

if(!isset($_SESSION['username']))
{
header("Location: index.php");
exit();
}

include "db.php";

/* Save Attendance */

if(isset($_POST['save']))
{

$name = $_POST['name'];
$date = $_POST['date'];
$status = $_POST['status'];

$sql = "INSERT INTO attendance(name,date,status)
VALUES('$name','$date','$status')";

mysqli_query($conn,$sql);

}

/* Delete Attendance */

if(isset($_GET['delete']))
{

$id = $_GET['delete'];

mysqli_query(
$conn,
"DELETE FROM attendance WHERE id=$id"
);

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Attendance Management</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Attendance Management</h1>

<form method="post" class="page-form">

<label>Name:</label>

<input
type="text"
name="name"
required>

<br><br>

<label>Date:</label>

<input
type="date"
name="date"
required>

<br><br>

<label>Status:</label>

<select name="status">

<option>Present</option>

<option>Absent</option>

</select>

<br><br>

<button
type="submit"
name="save">
Save Attendance </button>

</form>

<hr>

<h2>Search Attendance</h2>

<form method="GET" class="page-form">

<input
type="text"
name="search"
placeholder="Search by Name">

<input
type="date"
name="from_date">

<input
type="date"
name="to_date">

<button type="submit">
Search
</button>

</form>

<hr>

<h2>Attendance Records</h2>

<table border="1" cellpadding="10">

<tr>
<th>S.No.</th>
<th>Name</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

$sql = "SELECT * FROM attendance WHERE 1=1";

if(isset($_GET['search']) &&
$_GET['search'] != '')
{
$search = $_GET['search'];

$sql .= " AND name LIKE '%$search%'";
}

if(isset($_GET['from_date']) &&
$_GET['from_date'] != '')
{
$from = $_GET['from_date'];

$sql .= " AND date >= '$from'";
}

if(isset($_GET['to_date']) &&
$_GET['to_date'] != '')
{
$to = $_GET['to_date'];

$sql .= " AND date <= '$to'";
}

$result = mysqli_query(
$conn,
$sql
);
$sn = 1;
while($row = mysqli_fetch_assoc($result))
{

echo "<tr>
<td>".$sn."</td>

<td>".$row['name']."</td>

<td>".$row['date']."</td>

<td>".$row['status']."</td>

<td>

<a href='edit_attendance.php?id=".$row['id']."'>
Edit
</a>

|

<a href='attendance.php?delete=".$row['id']."'
onclick=\"return confirm('Delete this record?')\">
Delete
</a>

</td>

</tr>";
$sn++;
}

?>

</table>

<br><br>

<div class='back-btn'>

<a href='dashboard.php' class='btn'>
Back to Dashboard
</a>

</div>

<div class="footer">
    Designed by Aman Kumar
</div>

</body>

</html>
