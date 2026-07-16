<?php

include "../database/db.php";


// Find products expiring within 30 days

$query = "

SELECT * FROM assets

WHERE expiry_date BETWEEN CURDATE()

AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)

";


$result = $conn->query($query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Expiry Alerts</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Expiry Alerts
</h1>


<h3>
Products Expiring Within 30 Days
</h3>



<table border="1" cellpadding="10">


<tr>

<th>Product Name</th>

<th>Category</th>

<th>Expiry Date</th>

<th>Remaining Days</th>

</tr>



<?php


while($row = $result->fetch_assoc()){


    $expiry_date = new DateTime($row['expiry_date']);

    $today = new DateTime();


    $difference = $today->diff($expiry_date);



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

<?php

echo $difference->days . " days left";

?>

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