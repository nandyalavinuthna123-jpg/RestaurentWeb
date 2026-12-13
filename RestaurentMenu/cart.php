<html>
<head>
<title>Payment Page</title>
<style>
body{
margin:0;
font-family:Arial;
background:linear-gradient(120deg,#ff512f,#dd2476);
text-align:center;
}
.box{
background:white;
width:60%;
margin:50px auto;
padding:30px;
border-radius:25px;
box-shadow:0 0 20px black;
}
.item{
background:#eee;
padding:15px;
margin:10px;
border-radius:15px;
}
button{
background:#28a745;
color:white;
border:0;
padding:15px 30px;
border-radius:20px;
}
.pay{
background:#f5f5f5;
padding:20px;
border-radius:20px;
}
</style>
</head>
<body>
<div class="box">
<h1>🛒 Your Order</h1>
<div id="items"></div>
<h2>Total Amount: ₹<span id="total"></span></h2>
<h2>Payment Method</h2>

<div class="pay">

<input type="radio"
name="payment"
value="Cash On Delivery"
checked
onclick="hideQR()">

💵 Cash On Delivery

<br><br>

<input type="radio"
name="payment"
value="UPI"
onclick="showQR()">

📱 UPI Payment

</div>
<div id="upiBox" style="display:none; text-align:center; margin-top:20px;">

<h3>Scan & Pay</h3>

<img src="data:image/png;base64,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"
width="250"
height="250"
style="border:2px solid #333;border-radius:10px;">

<br><br>

<b>UPI ID:</b> crunchybytes@upi

</div>

<br>

<div id="upiBox" style="display:none;">

<h3>Scan & Pay</h3>

<img src="upi.png" width="250">

<br><br>

<b>UPI ID:</b> crunchybytes@upi

</div>

<br>

<button onclick="placeOrder()">
Place Order
</button>
</div>
<script>
<script>

function showQR()
{
    document.getElementById("upiBox").style.display="block";
}

function hideQR()
{
    document.getElementById("upiBox").style.display="none";
}

// Your placeOrder() function
function placeOrder()
{
    alert("Button Clicked");	
}

</script>

</body>
</html>