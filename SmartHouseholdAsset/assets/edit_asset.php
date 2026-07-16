<?php

include "../database/db.php";


// Get product id

$id = $_GET['id'];


// Fetch existing data

$query = "SELECT * FROM assets WHERE id='$id'";

$result = $conn->query($query);

$data = $result->fetch_assoc();



if(isset($_POST['update'])){


    $name = $_POST['name'];
    $category = $_POST['category'];
    $purchase_date = $_POST['purchase_date'];
    $expiry_date = $_POST['expiry_date'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];



    $update = "UPDATE assets SET

    name='$name',
    category='$category',
    purchase_date='$purchase_date',
    expiry_date='$expiry_date',
    amount='$amount',
    description='$description'

    WHERE id='$id'";



    if($conn->query($update)){


        header("Location: assets.php?category=$category");
        exit();


    }

    else{

        echo "Update Failed";

    }


}


?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Product</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Update Product
</h1>



<form method="POST">


<label>
Product Name
</label>

<br>

<input 
type="text" 
name="name"
value="<?php echo $data['name']; ?>"
>


<br><br>



<label>
Category
</label>

<br>


<select name="category">


<option>
<?php echo $data['category']; ?>
</option>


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


<input 
type="date"
name="purchase_date"
value="<?php echo $data['purchase_date']; ?>"
>


<br><br>




<label>
Expiry Date
</label>

<br>


<input 
type="date"
name="expiry_date"
value="<?php echo $data['expiry_date']; ?>"
>


<br><br>




<label>
Amount
</label>

<br>


<input 
type="number"
name="amount"
value="<?php echo $data['amount']; ?>"
>


<br><br>




<label>
Description
</label>

<br>


<textarea name="description"><?php echo $data['description']; ?></textarea>


<br><br>


<button name="update">
Update Product
</button>


</form>



<br>


<a href="assets.php?category=<?php echo $data['category']; ?>">
Back
</a>



</body>

</html>