<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

include './conn.php';




 //Inserting data in the database

 $fn = $_POST['fname'];


$ln = $_POST['lname'];


$email = $_POST['email'];


$contact = $_POST['contact'];


$address = $_POST['address'];

$password =  $_POST['password'];

$created_on =  $_POST['created_on'];



 $sql = "INSERT INTO users1 (first_name,last_name,address,email,contact,password,created_on) VALUES('$fn','$ln','$address','$email','$contact','$password','$created_on')";

 $insert =  mysqli_query($connection,$sql);

if ($insert) {
header("location:view.php");
               //echo "data submitted successfully";

                }

      else{
        echo "Failed to submit data to the database";
      }          


?> 