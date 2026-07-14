<?php

session_start();

include "db.php";

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM notices WHERE id=$id"
);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$title = $_POST['title'];
$description = $_POST['description'];

mysqli_query(
$conn,
"UPDATE notices
SET title='$title',
description='$description'
WHERE id=$id"
);

header("Location: notice.php");
exit();

}

?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Edit Notice</title>
</head>

<body>

<h1>Edit Notice</h1>

<form method="post">

Title:

<input
type="text"
name="title"
value="<?php echo $row['title']; ?>">

<br><br>

Description:

<br>

<textarea
name="description"
rows="5"
cols="40"><?php echo $row['description']; ?></textarea>

<br><br>

<button
type="submit"
name="update">
Update Notice
</button>

</form>

</body>
</html>