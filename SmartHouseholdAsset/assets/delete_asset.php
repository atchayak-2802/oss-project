<?php

include "../database/db.php";


// Get product id

$id = $_GET['id'];


// Delete product

$query = "DELETE FROM assets WHERE id='$id'";


if($conn->query($query)){


    header("Location: assets.php");

    exit();


}

else{


    echo "Delete Failed: " . $conn->error;


}


?>