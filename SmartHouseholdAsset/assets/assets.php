<?php

include "../database/db.php";


// Get selected category

if(isset($_GET['category'])){

    $category = $_GET['category'];

}
else{

    $category = "Electronics";

}


// Fetch products

$query = "SELECT * FROM assets 
          WHERE category='$category'";


$result = $conn->query($query);


?>


<!DOCTYPE html>
<html>

<head>

<title><?php echo $category; ?></title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
<?php echo $category; ?> Management
</h1>


<a href="add_asset.php?category=<?php echo $category; ?>">
Add New Product
</a>


<br><br>


<table border="1" cellpadding="10">


<tr>

<th>ID</th>
<th>Name</th>
<th>Purchase Date</th>
<th> Expiry Date</th>
<th>Amount</th>
<th>Description</th>
<th>Action</th>

</tr>



<?php


while($row = $result->fetch_assoc()){


?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['purchase_date']; ?>
</td>


<td>
<?php echo $row['expiry_date']; ?>
</td>


<td>
<?php echo $row['amount']; ?>
</td>


<td>
<?php echo $row['description']; ?>
</td>


<td>

<a href="edit_asset.php?id=<?php echo $row['id']; ?>">
Edit
</a>


|

<a href="delete_asset.php?id=<?php echo $row['id']; ?>">
Delete
</a>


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