<?php
include "db.php";

if(isset($_POST['save']))
{

$product=$_POST['product_name'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];

$sql="INSERT INTO products(product_name,quantity,price)
VALUES('$product','$quantity','$price')";

mysqli_query($conn,$sql);

header("Location:view_products.php");

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Add Product</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav>

<h2>Inventory Tracker</h2>

<div>

<a href="index.php">Home</a>

<a href="view_products.php">View Products</a>

</div>

</nav>

<div class="container">

<h2>Add Product</h2>

<form method="POST">

<input type="text"
name="product_name"
placeholder="Product Name"
required>

<input type="number"
name="quantity"
placeholder="Quantity"
required>

<input type="number"
step="0.01"
name="price"
placeholder="Price"
required>

<button name="save">Save Product</button>

</form>

<br>

<a class="btn" href="index.php">← Back to Home</a>

</div>

</body>

</html>