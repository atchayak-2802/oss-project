<?php

session_start();

include "database/db.php";


if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];


    $query = "SELECT * FROM users 
              WHERE username='$username' 
              AND password='$password'";


    $result = $conn->query($query);


    if($result->num_rows > 0){

        $_SESSION['username'] = $username;

        header("Location: dashboard.php");
        exit();

    }
    else{

        $error = "Invalid Username or Password";

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<title>SMART HOUSEHOLD MANAGEMENT SYSTEM</title>
<br><br>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<div class="login-box">

<h2>SMART HOUSEHOLD MANAGEMENT SYSTEM</h2>
<center>
<h4>LOGIN PAGE</h4>
</center>


<?php

if(isset($error)){
    echo "<p>$error</p>";
}

?>


<form method="POST">


<label>Username</label>

<input type="text" name="username" required>


<br><br>


<label>Password</label>

<input type="password" name="password" required>


<br><br>


<button type="submit" name="login">
Login
</button>


</form>


</div>


</body>

</html>