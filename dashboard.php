<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-box">
<h2>Welcome Admin</h2>

<a href="add_customer.php">Add Customer</a>
<a href="deposit.php">Deposit</a>
<a href="withdraw.php">Withdraw</a>
<a href="view_customers.php">View Customers</a>
<a href="transactions.php">Transactions</a>
<a href="index.php">Logout</a>

</div>

</body>
</html>
