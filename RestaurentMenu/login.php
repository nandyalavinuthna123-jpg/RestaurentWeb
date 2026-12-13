	<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Restaurant Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{

background:#f5f5f5;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

}

.container{

width:400px;

background:white;

padding:25px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.2);

}

h2{

text-align:center;

margin-bottom:20px;

color:#ff6600;

}

form{

display:none;

}

form.active{

display:block;

}

input{

width:100%;

padding:12px;

margin:10px 0;

border:1px solid #ccc;

border-radius:5px;

}

button{

width:100%;

padding:12px;

background:#ff6600;

color:white;

border:none;

border-radius:5px;

cursor:pointer;

font-size:16px;

}

button:hover{

background:#e65c00;

}

.links{

text-align:center;

margin-top:15px;

}

.links a{

color:#ff6600;

cursor:pointer;

text-decoration:none;

display:block;

margin-top:8px;

}

</style>

</head>

<body>

<div class="container">

<!-- Customer Login -->
<form id="customerLogin" class="active" action="customer_login.php" method="POST">


<h2>Customer Login</h2>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="login">

Login

</button>

<div class="links">

<a onclick="showRegister()">

New Customer? Register Here

</a>

<a onclick="showOwner()">

Owner Login

</a>

</div>

</form>

<!-- Customer Register -->

<form id="customerRegister"

action="customer_register.php"

method="POST">

<h2>Customer Registration</h2>

<input
type="text"
name="name"
placeholder="Full Name"
required>

<input
type="text"
name="mobile"
placeholder="Mobile Number"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="register">

Register

</button>

<div class="links">

<a onclick="showLogin()">

Already have an account? Login

</a>

</div>

</form>

<!-- Owner Login -->

<form id="ownerLogin"

action="owner_login.php"

method="POST">

<h2>Owner Login</h2>

<input
type="email"
name="email"
placeholder="Owner Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="login">

Owner Login

</button>

<div class="links">

<a onclick="showLogin()">

Customer Login

</a>

</div>

</form>
</div>

<script>

function showLogin(){

document.getElementById("customerLogin").classList.add("active");
document.getElementById("customerRegister").classList.remove("active");
document.getElementById("ownerLogin").classList.remove("active");

}

function showRegister(){

document.getElementById("customerLogin").classList.remove("active");
document.getElementById("customerRegister").classList.add("active");
document.getElementById("ownerLogin").classList.remove("active");

}

function showOwner(){

document.getElementById("customerLogin").classList.remove("active");
document.getElementById("customerRegister").classList.remove("active");
document.getElementById("ownerLogin").classList.add("active");

}

</script>

</body>
</html>