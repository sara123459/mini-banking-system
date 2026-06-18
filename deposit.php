<?php
include("db.php");

if(isset($_POST['deposit'])){
    $account = $_POST['account'];
    $amount = $_POST['amount'];

    mysqli_query($conn,"UPDATE customers SET balance = balance + $amount WHERE account_no='$account'");
    mysqli_query($conn,"INSERT INTO transactions(account_no,type,amount) 
    VALUES('$account','Deposit','$amount')");

    echo "Amount Deposited!";
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Deposit Money</h2>
<form method="post">
<input type="text" name="account" placeholder="Account Number" required><br>
<input type="number" name="amount" placeholder="Amount" required><br>
<button name="deposit">Deposit</button>
</form>
</body>
</html>
