<?php
include "./conn.php";

if($_POST){
$email = $_POST['email'];
$password =  $_POST['password'];
$sql = "SELECT * from users1 where email='$email' and password ='$password'";
//var_dump('daniel');
$login = mysqli_query($connection,$sql);
$rowCount = mysqli_num_rows($login);
if($rowCount > 0){

header("location:view.php");
}
else{
  //echo"Failed to log in";
  $error ="Failed to log in";
}
}
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Login</title>
  </head>
  <body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="register.php">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<div>
    
    <div class="row">
      <div class="col-sm-4"></div>
      <div class="col-sm-4">
<h1>Login</h1>


<form method="post" action = "login.php">
<?php
if(!empty($error)):?>
  <div class="alert alert-danger" role="alert"><?= $error ?></div>
<?php endif; ?>
  

  <div class="mb-3">
    <label for="" class="form-label">Email address</label>
    <input type="email" class="form-control" id="Email" name="email">
    <div  class="form-text">We'll never share your email with anyone else.</div>
  </div>


  <div class="mb-3">
    <label  class="form-label">Password</label>
    <input type="password" class="form-control" id="password1" name="password">
  </div>
  
  <button type="submit" class="btn btn-primary">Login</button>
</form>

    </div>

      </div>
      <div class="col-sm-4"></div>
</div>


    

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    
  </body>
</html>