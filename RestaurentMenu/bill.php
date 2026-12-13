<?php
session_start();
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Crunchy Bytes Bill</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f2f2f2;
padding:20px;
}

.bill{

max-width:500px;

margin:auto;

background:#fff;

padding:25px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.2);

}

h1{

text-align:center;

color:#ff6600;

margin-bottom:10px;

}

p{

margin:6px 0;

}

table{

width:100%;

margin-top:20px;

border-collapse:collapse;

}

table th,
table td{

border:1px solid #ddd;

padding:10px;

text-align:center;

}

table th{

background:#ff6600;

color:white;

}

.total{

margin-top:20px;

text-align:right;

font-size:18px;

font-weight:bold;

}

.status{

margin-top:20px;

text-align:center;

color:green;

font-size:20px;

font-weight:bold;

}

button{

width:100%;

padding:12px;

margin-top:25px;

background:#ff6600;

color:white;

border:none;

border-radius:6px;

font-size:16px;

cursor:pointer;

}

button:hover{

background:#e65c00;

}

@media(max-width:600px){

.bill{

padding:15px;

}

table{

font-size:14px;

}

}

</style>

</head>

<body>

<div class="bill">

<h1>Crunchy Bytes</h1>

<p><b>Bill No:</b>
CB<?php echo rand(10000,99999); ?>
</p>

<p><b>Date:</b>
<?php echo date("d-m-Y"); ?>
</p>

<p><b>Customer:</b> <?php echo $_SESSION['customer_name']; ?></p>

<hr>

<table>

<tr>

<th>Item</th>

<th>Qty</th>

<th>Price</th>

</tr>

<tbody id="billItems"></tbody>

</table>

<div class="total">

Subtotal : ₹<span id="subtotal"></span><br>

GST (5%) : ₹<span id="gst"></span><br>

Delivery : ₹50<br>

<hr>

Grand Total : ₹<span id="grandTotal"></span>

</div>

<hr>

Grand Total : ₹<span id="grandTotal"></span>



<div class="status">

✅ Payment Successful

</div>


</div>
<script>


let cart = JSON.parse(localStorage.getItem("bill")) || [];

let rows = "";

let subtotal = 0;

for(let i=0;i<cart.length;i++)
{

let amount = cart[i].price * cart[i].qty;

subtotal += amount;

rows += `
<tr>

<td>${cart[i].name}</td>

<td>${cart[i].qty}</td>

<td>₹${amount}</td>

</tr>
`;

}

let gst = Math.round(subtotal * 0.05);

let delivery = 50;

let grandTotal = subtotal + gst + delivery;

document.getElementById("billItems").innerHTML = rows;

document.getElementById("subtotal").innerHTML = subtotal;

document.getElementById("gst").innerHTML = gst;

document.getElementById("grandTotal").innerHTML = grandTotal;

</script>

</body>
</html>