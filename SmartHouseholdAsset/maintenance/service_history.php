<?php

include "../database/db.php";


// Fetch service history with product name

$query = "

SELECT 
maintenance.id,
assets.name,
assets.category,
maintenance.service_date,
maintenance.service_details,
maintenance.cost

FROM maintenance

JOIN assets

ON maintenance.asset_id = assets.id

ORDER BY maintenance.service_date DESC

";


$result = $conn->query($query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Service History</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Service History
</h1>


<a href="add_service.php">
Add Service Record
</a>


<br><br>



<table border="1" cellpadding="10">


<tr>

<th>Product</th>

<th>Category</th>

<th>Service Date</th>

<th>Service Details</th>

<th>Cost</th>

</tr>



<?php


while($row = $result->fetch_assoc()){


?>


<tr>


<td>
<?php echo $row['name']; ?>
</td>



<td>
<?php echo $row['category']; ?>
</td>



<td>
<?php echo $row['service_date']; ?>
</td>



<td>
<?php echo $row['service_details']; ?>
</td>



<td>
<?php echo $row['cost']; ?>
</td>



</tr>


<?php

}

?>


</table>



<br>


<a href="../dashboard.php">
Back to Dashboard
</a>


</body>

</html>