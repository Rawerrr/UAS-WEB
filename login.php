<?php session_start(); ?>

<!doctype html>
<html>
<head>
    <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=BBH+Bartle:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">

<style>
body {
    background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)),
    url('/prak_web2/asset/bg.jpg');
    background-size: cover ;
    background-position: center;
    background-attachment:local ;
    background-repeat: no-repeat;
    color: white;
    min-height: 100vh;
}
h3{
    text-align: center;
    padding-top: 2rem;
    margin-bottom: 80px;
}
input{
    width: 10px;
}
button{
    margin-top: 1rem;
}
div{
    margin-top: 0.5rem;
}
</style>
</head>
<body>

<h3 style="font-family: 'BBH Bartle', sans-serif; font-size: 3rem;">Login</h3>

<form method="POST" action="ceklogin.php" style="font-family: 'Fjalla One'; font-size: 1.5rem;">
    Username :
<div class="input-group flex-nowrap">
  <span class="input-group-text" id="addon-wrapping">@</span>
  <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" name="username" required>
</div>

    Password :
<div class="input-group flex-nowrap">
  <span class="input-group-text" id="addon-wrapping">@</span>
  <input type="password" class="form-control" placeholder="Password" aria-label="Username" aria-describedby="addon-wrapping" name="password" required>
</div>

<button type="submit" class="btn btn-primary">Login</button>
</form>

</body>
</html>
