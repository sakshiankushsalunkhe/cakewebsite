<!DOCTYPE html>
<html>
<head>
<title>Order Cake</title>

<style>

body{
font-family: Arial;
background:#fcb2ce;
text-align:center;
}

form{
width:400px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px gray;
text-align:left;
}

label{
font-weight:bold;
}

input,textarea{
width:100%;
padding:10px;
margin:8px 0 15px 0;
border-radius:5px;
border:1px solid gray;
}

button{
background:#bf6286;
color:white;
border:none;
padding:10px;
cursor:pointer;
border-radius:5px;
width:100%;
}

h2{
margin-bottom:20px;
}

</style>

</head>

<body>

<h2>🎂 Place Your Cake Order</h2>

<form action="process_order.php" method="POST">

<label>Your Name:</label>
<input type="text" name="name" required>

<label>Phone Number:</label>
<input type="text" name="phone" required>

<label>Email:</label>
<input type="email" name="email">

<label>Delivery Address:</label>
<textarea name="address" required></textarea>

<label>Quantity:</label>
<input type="number" name="quantity" min="1" required>

<button type="submit">Place Order</button>

</form>

</body>
</html>