<?php

include("../database/db.php");

if(!isset($_GET['id']))
{
    header("Location: maintenance.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM maintenance WHERE id='$id'";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $asset_id = $_POST['asset_id'];
    $service_date = $_POST['service_date'];
    $next_service_date = $_POST['next_service_date'];
    $service_type = $_POST['service_type'];
    $technician = $_POST['technician'];
    $service_cost = $_POST['service_cost'];
    $remarks = $_POST['remarks'];

    $update = "UPDATE maintenance SET

    asset_id='$asset_id',

    service_date='$service_date',

    next_service_date='$next_service_date',

    service_type='$service_type',

    technician='$technician',

    service_cost='$service_cost',

    remarks='$remarks'

    WHERE id='$id'";

    if(mysqli_query($conn,$update))
    {
        echo "<script>
        alert('Service Updated Successfully');
        window.location='maintenance.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Error while Updating');
        </script>";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Service</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav>

<a href="../dashboard.php">Dashboard</a>

<a href="../assets/assets.php">Assets</a>

<a href="../documents/documents.php">Documents</a>

<a href="maintenance.php">Maintenance</a>

<a href="../reports/reports.php">Reports</a>

</nav>

<div class="container">

<h1>Edit Service</h1>

<form method="POST">

<label>Select Asset</label>

<select name="asset_id" required>

<?php

$assets = mysqli_query($conn,"SELECT * FROM assets");

while($asset = mysqli_fetch_assoc($assets))
{

?>

<option
value="<?php echo $asset['id']; ?>"

<?php

if($asset['id']==$row['asset_id'])
{
    echo "selected";
}

?>

>

<?php echo $asset['asset_name']; ?>

</option>

<?php

}

?>

</select>

<label>Service Date</label>

<input
type="date"
name="service_date"
value="<?php echo $row['service_date']; ?>"
required>

<label>Next Service Date</label>

<input
type="date"
name="next_service_date"
value="<?php echo $row['next_service_date']; ?>"
required>

<label>Service Type</label>

<input
type="text"
name="service_type"
value="<?php echo $row['service_type']; ?>"
required>

<label>Technician</label>

<input
type="text"
name="technician"
value="<?php echo $row['technician']; ?>"
required>

<label>Service Cost</label>

<input
type="number"
step="0.01"
name="service_cost"
value="<?php echo $row['service_cost']; ?>"
required>

<label>Remarks</label>

<textarea
name="remarks"
rows="4"><?php echo $row['remarks']; ?></textarea>

<br>

<button
type="submit"
name="update">

Update Service

</button>

</form>

</div>

</body>

</html>