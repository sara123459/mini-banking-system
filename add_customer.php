<?php
include("db.php");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $account = rand(10000000,99999999);

    mysqli_query($conn,"INSERT INTO customers(name,email,account_no) 
    VALUES('$name','$email','$account')");

    echo "Customer Added! Account No: $account";
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Customer</h2>
<form method="post">
<input type="text" name="name" placeholder="Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<button name="add">Add</button>
</form>
</body>
</html>
