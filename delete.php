<?php

include "db.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");
// Reset IDs
mysqli_query($conn, "SET @count = 0");
mysqli_query($conn, "UPDATE products SET id = @count:= @count + 1");

// Reset AUTO_INCREMENT
mysqli_query($conn, "ALTER TABLE products AUTO_INCREMENT = 1");
header("Location:view_products.php");

?>