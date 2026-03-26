<?php

include "connect.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "INSERT INTO orders(name,phone,email,address)
VALUES('$name','$phone','$email','$address')";

if(mysqli_query($conn,$sql)){
echo "Order Placed Successfully";
}else{
echo "Error";
}

?>