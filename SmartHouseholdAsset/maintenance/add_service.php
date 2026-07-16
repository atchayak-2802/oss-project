<?php

include "../database/db.php";


// Fetch all products

$products = $conn->query(
    "SELECT * FROM assets"
);



if(isset($_POST['add'])){


    $asset_id = $_POST['asset_id'];
    $service_date = $_POST['service_date'];
    $service_details = $_POST['service_details'];
    $cost = $_POST['cost'];



    $query = "

    INSERT INTO maintenance

    (asset_id, service_date, service_details, cost)

    VALUES

    ('$asset_id',
     '$service_date',
     '$service_details',
     '$cost')

    ";



    if($conn->query($query)){


        header("Location: service_history.php");

        exit();


    }

    else{


        echo "Error: ".$conn->error;


    }


}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add Service</title>

<link rel="stylesheet" href="../css/style.css">

</head>


<body>


<h1>
Add Service Record
</h1>



<form method="POST">


<label>
Select Product
</label>

<br>


<select name="asset_id">


<?php

while($row = $products->fetch_assoc()){

?>


<option value="<?php echo $row['id']; ?>">

<?php echo $row['name']; ?>

</option>


<?php

}

?>


</select>


<br><br>



<label>
Service Date
</label>

<br>


<input type="date" name="service_date" required>


<br><br>




<label>
Service Details
</label>

<br>


<textarea name="service_details"></textarea>


<br><br>




<label>
Service Cost
</label>

<br>


<input type="number" name="cost">


<br><br>



<button name="add">
Add Service
</button>



</form>



<br>


<a href="service_history.php">
View Service History
</a>



</body>

</html>