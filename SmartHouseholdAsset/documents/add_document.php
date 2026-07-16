<?php

include("../database/db.php");

if(isset($_POST['save']))
{
    $document_name = trim($_POST['document_name']);
    $document_number = trim($_POST['document_number']);
    $issue_date = $_POST['issue_date'];
    $expiry_date = $_POST['expiry_date'];
    $notes = trim($_POST['notes']);

    if($document_name != "" && $document_number != "" && $issue_date != "" && $expiry_date != "")
    {
        $sql = "INSERT INTO documents
        (document_name, document_number, issue_date, expiry_date, notes)
        VALUES
        ('$document_name','$document_number','$issue_date','$expiry_date','$notes')";

        if(mysqli_query($conn,$sql))
        {
            echo "<script>
            alert('Document Added Successfully');
            window.location='documents.php';
            </script>";
        }
        else
        {
            echo "<script>
            alert('Error while adding document');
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

<title>Add Document</title>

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

<h1>Add Document</h1>

<form method="POST">

<label>Document Name</label>

<input
type="text"
name="document_name"
placeholder="Enter Document Name"
required>

<label>Document Number</label>

<input
type="text"
name="document_number"
placeholder="Enter Document Number"
required>

<label>Issue Date</label>

<input
type="date"
name="issue_date"
required>

<label>Expiry Date</label>

<input
type="date"
name="expiry_date"
required>

<label>Notes</label>

<textarea
name="notes"
rows="4"
placeholder="Enter Notes (Optional)"></textarea>

<br>

<button
type="submit"
name="save">

Save Document

</button>

</form>

</div>

</body>

</html>