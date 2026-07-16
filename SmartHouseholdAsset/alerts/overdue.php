<?php

include "../database/db.php";


// Find expired products

$query = "

SELECT * FROM assets

WHERE expiry_date < CURDATE()

";


$result = $conn->query($query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Overdue Alerts</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Overdue Products
</h1>


<h3>
Products Already Expired
</h3>



<table border="1" cellpadding="10">


<tr>

<th>Product Name</th>

<th>Category</th>

<th>Expiry Date</th>

<th>Status</th>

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
<?php echo $row['expiry_date']; ?>
</td>



<td>

Overdue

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