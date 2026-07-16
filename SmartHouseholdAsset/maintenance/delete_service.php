<?php

include("../database/db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $delete = "DELETE FROM maintenance WHERE id='$id'";

    if(mysqli_query($conn, $delete))
    {
        echo "<script>
        alert('Service Record Deleted Successfully');
        window.location='maintenance.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Unable to Delete Service Record');
        window.location='maintenance.php';
        </script>";
    }
}
else
{
    header("Location: maintenance.php");
    exit();
}

?>