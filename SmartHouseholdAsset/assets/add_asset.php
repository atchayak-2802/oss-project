<?php

include "../database/db.php";


if(isset($_POST['add'])){


    $name = $_POST['name'];
    $category = $_POST['category'];
    $purchase_date = $_POST['purchase_date'];
    $expiry_date = $_POST['expiry_date'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];



    $query = "INSERT INTO assets
    (name, category, purchase_date, expiry_date, amount, description)

    VALUES

    ('$name',
     '$category',
     '$purchase_date',
     '$expiry_date',
     '$amount',
     '$description')";



    if($conn->query($query)){


        header("Location: assets.php?category=$category");
        exit();


    }

    else{

        echo "Error: " . $conn->error;

    }


}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add Product</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Add Household Product
</h1>



<form method="POST">


<label>
Product Name
</label>

<br>

<input type="text" name="name" required>


<br><br>



<label>
Category
</label>

<br>


<select name="category">


<option>
Electronics
</option>


<option>
Documents
</option>


<option>
Vehicles
</option>


<option>
Kitchen Appliances
</option>


<option>
Security Devices
</option>


</select>


<br><br>



<label>
Purchase Date
</label>

<br>

<input type="date" name="purchase_date">


<br><br>




<label>
Expiry Date
</label>

<br>

<input type="date" name="expiry_date">


<br><br>




<label>
Amount
</label>

<br>

<input type="number" name="amount">


<br><br>




<label>
Description
</label>

<br>

<textarea name="description"></textarea>


<br><br>



<button name="add">
Add Product
</button>



</form>



<br>


<a href="../dashboard.php">
Back to Dashboard
</a>



</body>

</html>