<?php

include("../database/db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $delete = "DELETE FROM documents WHERE id='$id'";

    if(mysqli_query($conn, $delete))
    {
        echo "<script>
        alert('Document Deleted Successfully');
        window.location='documents.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Unable to Delete Document');
        window.location='documents.php';
        </script>";
    }
}
else
{
    header("Location: documents.php");
    exit();
}

?>