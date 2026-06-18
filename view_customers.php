<?php
include("db.php");
$result = mysqli_query($conn,"SELECT * FROM customers");
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Customers List</h2>
<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Account No</th>
<th>Balance</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['account_no']; ?></td>
<td><?php echo $row['balance']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
