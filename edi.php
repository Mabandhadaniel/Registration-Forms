<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);


include "./conn.php";

$id = $_GET['id'];
//var_dump($id);return
$sql = "SELECT * FROM users1  WHERE id ='$id'";



$result = mysqli_query($connection,$sql);

$data = mysqli_fetch_assoc($result);
//var_dump($data);
if($_POST) {

//Inserting data in the database

 $fn = $_POST['fname'];


$ln = $_POST['lname'];


$email = $_POST['email'];


$contact = $_POST['contact'];


$address = $_POST['address'];


$created_on =  $_POST['created_on'];

$sql = "UPDATE  users1 SET first_name='$fn',last_name='$ln',address='$address',email='$email',contact='$contact',created_on='$created_on' WHERE id='$id'"; 
//$insert =  mysqli_query($connection,$sql);

//execution

$edit = mysqli_query($connection,$sql);

if ($edit){
header("location:view.php");
}
else{
  echo"Failed to edit";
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

    <title>Welcome</title>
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
<h1>Registration</h1>


<form method="post" action = "edi.php? id= <?= $id ?>">

<!--div class="mb-3-->
    <!--label  class="form-label">ID</label-->
    <input type="hidden" class="form-control" id="id" name="id" value="<?= $data ['id']; ?> ">
  <!-- </div-->
  
  <div class="mb-3">
    <label  class="form-label">First Name</label>
    <input type="text" class="form-control" id="fname" name="fname" value="<?=$data['first_name'];?>">
  </div>

  <div class="mb-3">
    <label  class="form-label">Last Name</label>
    <input type="text" class="form-control" id="Lname" name="lname"value=" <?= $data['last_name'];?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Email address</label>
    <input type="email" class="form-control" id="Email" name="email" value=" <?= $data['email'];?>">
    <div  class="form-text">We'll never share your email with anyone else.</div>
  </div>


  <div class="mb-3">
    <label  class="form-label">Contact</label>
    <input type="text" class="form-control" id="contact" name="contact"value=" <?= $data['contact'];?>">
  </div>


  <div class="mb-3">
    <label  class="form-label">Address</label>
    <input type="text" class="form-control" id="address" name="address"value=" <?= $data['address'];?>">
  </div>

  <div class="mb-3">
    <label  class="form-label">Created_on</label>
    <input type="date" class="form-control" id="create" name="created_on" value=" <?= $data['created_on'];?>">
  </div>
  
  <button type="submit" class="btn btn-primary">Save</button>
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