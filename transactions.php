<?php
include("db.php");
$result = mysqli_query($conn,"SELECT * FROM transactions ORDER BY date DESC");
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Transaction History</h2>
<table border="1">
<tr>
<th>Account</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['account_no']; ?></td>
<td><?php echo $row['type']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
