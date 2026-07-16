<?php

include("../database/db.php");

if(!isset($_GET['id']))
{
    header("Location: documents.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM documents WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $document_name = trim($_POST['document_name']);
    $document_number = trim($_POST['document_number']);
    $issue_date = $_POST['issue_date'];
    $expiry_date = $_POST['expiry_date'];
    $notes = trim($_POST['notes']);

    if($document_name != "" && $document_number != "" && $issue_date != "" && $expiry_date != "")
    {
        $update = "UPDATE documents SET

        document_name='$document_name',

        document_number='$document_number',

        issue_date='$issue_date',

        expiry_date='$expiry_date',

        notes='$notes'

        WHERE id='$id'";

        if(mysqli_query($conn,$update))
        {
            echo "<script>
            alert('Document Updated Successfully');
            window.location='documents.php';
            </script>";
        }
        else
        {
            echo "<script>
            alert('Error while updating document');
            </script>";
        }
    }
    else
    {
        echo "<script>
        alert('Please fill all required fields');
        </script>";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Document</title>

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

<h1>Edit Document</h1>

<form method="POST">

<label>Document Name</label>

<input
type="text"
name="document_name"
value="<?php echo $row['document_name']; ?>"
required>

<label>Document Number</label>

<input
type="text"
name="document_number"
value="<?php echo $row['document_number']; ?>"
required>

<label>Issue Date</label>

<input
type="date"
name="issue_date"
value="<?php echo $row['issue_date']; ?>"
required>

<label>Expiry Date</label>

<input
type="date"
name="expiry_date"
value="<?php echo $row['expiry_date']; ?>"
required>

<label>Notes</label>

<textarea
name="notes"
rows="4"><?php echo $row['notes']; ?></textarea>

<br>

<button
type="submit"
name="update">

Update Document

</button>

</form>

</div>

</body>

</html>