<?php

include("../database/db.php");

$query = "SELECT * FROM documents ORDER BY id DESC";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Documents</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav>

<a href="../dashboard.php">Dashboard</a>

<a href="../assets/assets.php">Assets</a>

<a href="documents.php">Documents</a>

<a href="../maintenance/maintenance.php">Maintenance</a>

<a href="../reports/reports.php">Reports</a>

</nav>

<div class="container">

<h1>Document Management</h1>

<br>

<a href="add_document.php">
<button>Add New Document</button>
</a>

<br><br>

<table>

<tr>

<th>ID</th>

<th>Document Name</th>

<th>Document Number</th>

<th>Issue Date</th>

<th>Expiry Date</th>

<th>Status</th>

<th>Actions</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

    $today = date("Y-m-d");

    if($row['expiry_date'] < $today)
    {
        $status = "Expired";
    }
    else
    {
        $days = floor((strtotime($row['expiry_date']) - strtotime($today))/86400);

        if($days <= 30)
        {
            $status = "Expiring Soon";
        }
        else
        {
            $status = "Active";
        }
    }

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['document_name']; ?></td>

<td><?php echo $row['document_number']; ?></td>

<td><?php echo $row['issue_date']; ?></td>

<td><?php echo $row['expiry_date']; ?></td>

<td><?php echo $status; ?></td>

<td>

<a class="view"
href="document_history.php?id=<?php echo $row['id']; ?>">
View
</a>

&nbsp;

<a class="edit"
href="edit_document.php?id=<?php echo $row['id']; ?>">
Edit
</a>

&nbsp;

<a class="delete"
href="delete_document.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this document?');">
Delete
</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>