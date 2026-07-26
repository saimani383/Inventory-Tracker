<?php
include "db.php";

$id = $_GET['id'];

if(isset($_POST['update']))
{
$product=$_POST['product_name'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];

mysqli_query($conn,"UPDATE products SET
product_name='$product',
quantity='$quantity',
price='$price'
WHERE id=$id");

header("Location:view_products.php");
}

$result=mysqli_query($conn,"SELECT * FROM products WHERE id=$id");

$row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html>

<head>

<title>Edit</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>Edit Product</h2>

<form method="POST">

<input type="text" name="product_name"
value="<?php echo $row['product_name']; ?>">

<input type="number" name="quantity"
value="<?php echo $row['quantity']; ?>">

<input type="number" step="0.01"
name="price"
value="<?php echo $row['price']; ?>">

<button name="update">Update</button>

</form>

</body>

</html>