<?php
$hostname = '127.0.0.1';

$username = 'root';

$password = 'password';

$database = 'faikisa1';

$connection = mysqli_connect($hostname,$username,$password,$database);
 
if ($connection) {

              // echo 'data submitted successfully to the DB';

                }

      else{
        echo 'Failed to submit data to the DB';
      }          


?>