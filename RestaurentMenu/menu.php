<?php
session_start();

if(!isset($_SESSION['customer_name']))
{
    header("Location: login.html");
    exit();
}
?>
<html>
<head>
<title>Crunchy bytes Menu</title>
<style>
body{
margin:0;
font-family:Arial;
background:#111;
color:white;
}
.header{
background:#ff5722;
text-align:center;
padding:25px;
}
.header h1{
font-size:45px;
color:#fff700;
}
.cart{
position:fixed;
right:20px;
top:20px;
background:white;
color:black;
padding:15px;
border-radius:20px;
font-weight:bold;
}
.container{
display:flex;
flex-wrap:wrap;
justify-content:center;
}
.card{
width:270px;
background:white;
color:black;
margin:20px;
border-radius:20px;
overflow:hidden;
text-align:center;
box-shadow:0 0 20px orange;
}
.card img{
width:100%;
height:180px;
object-fit:cover;
}
.card h2{
color:#ff5722;
}
.price{
color:green;
font-size:22px;
font-weight:bold;
}
button{
background:#ff5722;
color:white;
border:none;
padding:12px 25px;
border-radius:20px;
margin:10px;
cursor:pointer;
}
button:hover{
background:#e91e63;
}
.checkout{
text-align:center;
margin:30px;
}
.customer{
position:fixed;
top:20px;
left:20px;
background:white;
color:black;
padding:15px;
border-radius:10px;
box-shadow:0 0 10px gray;
z-index:1000;
font-size:14px;
}

.customer h3{
margin:0 0 8px;
color:#ff5722;
}

.customer p{
margin:4px 0;
}
</style>
</head>
<body>
<div class="customer">
    <h3>Welcome, <?php echo $_SESSION['customer_name']; ?></h3>
    <p>Email: <?php echo $_SESSION['customer_email']; ?></p>
    <p>Mobile: <?php echo $_SESSION['customer_mobile']; ?></p>
</div>

<div class="header">
<h1>🍴 Cruchy bytes</h1>
<p>Premium Online Food Ordering</p>
</div>
<div class="cart">
🛒 Cart :
<span id="count">0</span>
<br>
₹<span id="total">0</span>
</div>
<div class="container">
<div class="card">
<img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0">
<h2>Veg Biryani</h2>
<p>Fresh Vegetable Biryani</p>
<div class="price">₹160</div>
<button onclick="addCart('veg biryani',160)">
Add To Cart
</button>
</div>
<div class="card">
<img src="data:image/jpeg;base64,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">
<h2>Chicken Biryani</h2>
<p>Hyderabadi Special</p>
<div class="price">₹220</div>
<button onclick="addCart('Chicken Biryani',220)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1585032226651-759b368d7246">
<h2>Noodles</h2>
<p>Chinese Style</p>
<div class="price">₹140</div>
<button onclick="addCart('noodles',140)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7">
<h2>Paneer Curry</h2>
<p>Special Curry</p>
<div class="price">₹190</div>
<button onclick="addCart('Paneer Curry',190)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1545247181-516773cae754">
<h2>Mutton Curry</h2>
<div class="price">₹280</div>
<button onclick="addCart('Mutton Curry',280)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af">
<h2>Sandwich</h2>
<div class="price">₹120</div>
<button onclick="addCart('Sandwich',120)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877">
<h2>French Fries</h2>
<div class="price">₹100</div>
<button onclick="addCart('French Fries',100)">
Add To Cart
</button>
</div>
<div class="card">
<img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd">
<h2>Burger</h2>
<div class="price">₹150</div>
<button onclick="addCart('Burger',150)">
Add To Cart
</button>
</div>
</div>
<div class="checkout">
<button onclick="checkout()">
Buy Now - Proceed To Payment
</button>
</div>
<script>
localStorage.clear();

let cart = JSON.parse(localStorage.getItem("cart")) || [];

updateCart();

function addCart(name, price)
{
    let found = false;

    for(let i = 0; i < cart.length; i++)
    {
        if(cart[i].name == name)
        {
            cart[i].qty++;
            found = true;
            break;
        }
    }

    if(found == false)
    {
        cart.push({
            name: name,
            price: price,
            qty: 1
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    updateCart();

    alert(name + " Added To Cart");
}

function updateCart()
{
    let count = 0;
    let total = 0;

    for(let i = 0; i < cart.length; i++)
    {
        count += Number(cart[i].qty);
        total += Number(cart[i].price) * Number(cart[i].qty);
    }

    document.getElementById("count").innerHTML = count;
    document.getElementById("total").innerHTML = total;

    localStorage.setItem("total", total);
}

function checkout()
{
    if(cart.length == 0)
    {
        alert("Cart is Empty");
    }
    else
    {
        window.location = "cart.php";
    }
}

</script>
</body>
</html>