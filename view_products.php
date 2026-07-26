<?php
include "db.php";

$result=mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>

<html>

<head>

<title>View Products</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav>

<h2>Inventory Tracker</h2>

<div>

<a href="index.php">Home</a>

<a href="add_product.php">Add Product</a>

</div>

</nav>

<div class="container">

<h2>Available Products</h2>

<table>

<tr>

<th>ID</th>

<th>Product</th>

<th>Quantity</th>

<th>Price</th>

<th>Action</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹ <?php echo $row['price']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id'];?>">Edit</a>

|

<a href="delete.php?id=<?php echo $row['id'];?>">Delete</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<a class="btn" href="index.php">← Back to Home</a>

</div>

</body>

</html>