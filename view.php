<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


include './conn.php';



$sql = "SELECT * FROM users1";

$result = mysqli_query($connection,$sql);//most commonly used to execute data 

$data =  mysqli_fetch_all($result,MYSQLI_ASSOC);




//if($result -> num_rows>0) {
//
//  $data = mysqli_fetch_assoc($result);
//}
//
//else {
//echo "TAble is empty";
//
//}

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Registration System</title>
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
    
    <!--div class="row"-->
    <!--div class="col-sm-4"></div-->
      <!--div class="col-sm-4"-->
<h1 style="text-align:center">Registered Members</h1>


<!--form method="post" action = "process.php"-->
  
  

  <table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Emails</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Created_on</th>
      <th>Actions</th>
    </tr>
    
  </thead>
  
  <tbody>
    <?php foreach($data as $item){?>
   
    <tr>
      <div>
        
      <th><?php echo $item['id'] ;?></th>
      <td><?php echo $item['first_name'] ;?></td>
      <td><?php echo $item['last_name'] ;?></td>
      <td><?php echo $item['email'] ;?></td>
      <td><?php echo $item['contact'] ;?></td>
      <td><?php echo $item['address'] ;?></td>
      <td><?php echo $item['created_on'] ;?></td>



<!--td><button type="button" class="btn btn-primary">View</button></td>

    
    
<td><button type="button" class="btn btn-success">Edit</button></td>



    <td><button type="button" class="btn btn-danger">Delete</button></td-->
    <td>
<a href=""class="btn btn-primary" >View</a>
<a href="edi.php?id=<?= $item['id']?>" class="btn btn-primary">Edit</a>
<a href="del.php?id=<?= $item['id']?>" class="btn btn-danger">Delete</a>

    </td>
</div>
    </tr>
    
    <?php }?>
  </tbody>
</table>

    </div>

   
</div>

 <!--div class="col-sm-4"></div-->
</div>


    

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    
  </body>
</html>
