<?php

include "db.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=attendance_report.csv');

$output = fopen('php://output', 'w');

fputcsv(
$output,
array(
'S.No',
'Name',
'Date',
'Status'
)
);

$result = mysqli_query(
$conn,
"SELECT * FROM attendance"
);

$sn = 1;

while($row = mysqli_fetch_assoc($result))
{

fputcsv(
$output,
array(
$sn,
$row['name'],
$row['date'],
$row['status']
)
);

$sn++;

}

fclose($output);

exit();

?>