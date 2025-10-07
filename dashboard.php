<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Ivory Bakery & Coffee</title>
<style>
body{font-family:Arial,sans-serif;background:#FFF8E7;color:#6B4226;text-align:center;padding:50px;}
button{padding:10px 20px;background:#E2B7A0;color:#6B4226;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#6B4226;color:#E2B7A0;}
</style>
</head>
<body>

<h2>Welcome, <span id="userName"></span></h2>
<button onclick="logout()">Logout</button>

<script>
// Protect dashboard
let currentUser = JSON.parse(localStorage.getItem("currentUser"));
if(!currentUser){
    window.location.href = "login.html";
} else {
    document.getElementById("userName").innerText = currentUser.fullname;
}

// Logout function
function logout(){
    fetch("logout.php").then(()=>localStorage.removeItem("currentUser")).then(()=>window.location.href="login.html");
}
</script>

</body>
</html>
