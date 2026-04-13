<?php
include '../config/db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=athletes.csv');

$output = fopen("php://output", "w");

fputcsv($output, ['Name','Mobile','Age','Competition']);

$result = $conn->query("SELECT * FROM athletes");

while($row = $result->fetch_assoc()){
    fputcsv($output, [
        $row['full_name'],
        $row['mobile'],
        $row['age'],
        $row['competition']
    ]);
}

fclose($output);
?>