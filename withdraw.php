<?php
include("db.php");

if(isset($_POST['withdraw'])){
    $account = $_POST['account'];
    $amount = $_POST['amount'];

    $check = mysqli_query($conn,"SELECT balance FROM customers WHERE account_no='$account'");
    $row = mysqli_fetch_assoc($check);

    $current_balance = $row['balance'];

    // Check minimum balance condition
    if(($current_balance - $amount) >= 1000){
        mysqli_query($conn,"UPDATE customers SET balance = balance - $amount WHERE account_no='$account'");
        mysqli_query($conn,"INSERT INTO transactions(account_no,type,amount) 
        VALUES('$account','Withdraw','$amount')");
        echo "Amount Withdrawn Successfully!";
    } else {
        echo "Minimum balance of 1000 must be maintained!";
    }
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Withdraw Money</h2>
<form method="post">
<input type="text" name="account" placeholder="Account Number" required><br>
<input type="number" name="amount" placeholder="Amount" required><br>
<button name="withdraw">Withdraw</button>
</form>
</body>
</html>