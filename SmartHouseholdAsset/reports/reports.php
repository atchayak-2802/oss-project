<?php

include "../database/db.php";


// Total products

$total_products = $conn->query(
    "SELECT COUNT(*) AS total FROM assets"
);

$product_count = $total_products->fetch_assoc();


// Total product expense

$total_amount = $conn->query(
    "SELECT SUM(amount) AS total FROM assets"
);

$product_expense = $total_amount->fetch_assoc();


// Total maintenance expense

$total_service = $conn->query(
    "SELECT SUM(cost) AS total FROM maintenance"
);

$service_expense = $total_service->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Reports</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<h1>Household Reports</h1>

<h2>Overall Summary</h2>

<p>
<b>Total Products :</b>
<?php echo $product_count['total']; ?>
</p>

<p>
<b>Product Purchase Expense :</b>
₹ <?php echo $product_expense['total'] ?? 0; ?>
</p>

<p>
<b>Maintenance Expense :</b>
₹ <?php echo $service_expense['total'] ?? 0; ?>
</p>

<p>
<b>Total Expense :</b>

₹

<?php

$total =
($product_expense['total'] ?? 0)
+
($service_expense['total'] ?? 0);

echo $total;

?>

</p>

<br>

<a href="../dashboard.php">
Back to Dashboard
</a>

</body>

</html>