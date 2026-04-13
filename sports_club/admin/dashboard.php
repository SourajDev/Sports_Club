<?php
require "../backend/config/db.php";

$sql = "SELECT * FROM athletes2";
$result = $conn->query($sql);
?>

<h2>Athlete Registrations</h2>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Mobile</th>
        <th>Age Group</th>
        <th>Competition</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['full_name'] ?></td>
        <td><?= $row['mobile'] ?></td>
        <td><?= $row['age'] ?></td>
        <td><?= $row['compitition'] ?></td>
        <td><?= $row['status'] ?? 'Pending' ?></td>
        <td>
            <a href="view.php?id=<?= $row['id'] ?>">View</a>
        </td>
    </tr>
    <?php } ?>
</table>