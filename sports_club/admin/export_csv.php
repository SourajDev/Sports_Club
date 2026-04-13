<?php


require "../backend/config/db.php";

extract($_POST);

if(isset($submit)){
    $output = fopen("php://output", "w");
    fputcsv($output,array("full_name","dob","mobile","email"));
    $sql= "select * from athletes2";
    $query = mysqli_query($conn,$sql);
    while($data = mysqli_fetch_assoc($query)){
        fputcsv($output,$data);
    }
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition:attachment; filename=Data.csv");
    fclose($output); 
}





?>