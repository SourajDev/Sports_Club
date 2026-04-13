<?php

require "../config/db.php";

$name = $_POST['full_name'];
$guardian = $_POST['guardian'];
$dob = $_POST['dob'];
$age = $_POST["age"];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$address = $_POST['address'];
$club = $_POST['club'];
$competition = $_POST['compitition'];

//FILE UPLOAD
$photo = $_FILES['photo']['name'];

// INSERT QUERY
$sql = "INSERT INTO athletes2 
(full_name,dob,mobile,email,guardian,address,club,age,compitition,photo)
VALUES 
('$name','$dob','$mobile','$email','$guardian','$address','$club','$age','$competition','$photo')";

if ($conn->query($sql)) {
    echo "Registration Successful";
} else {
    echo "Error: " . $conn->error;
}
?>