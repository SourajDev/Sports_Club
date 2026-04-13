<?php
require "../backend/config/db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM athletes2 WHERE id=$id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>

<h2><?= $data['full_name'] ?></h2>
<p>DOB: <?= $data['dob'] ?></p>
<p>Mobile: <?= $data['mobile'] ?></p>
<p>Email: <?= $data['email'] ?></p>
<h3>Documents Download</h3>
<!-- <a href="../uploads/<?= $data['document'] ?>" download>Download Document</a> -->


<form action="export_csv.php" method="post">
    <input type="submit" value="Export to csv" name="submit">
</form>