<?php

include './conn.php';
$id = $_GET['id'];

//var_dump($id);return;

$sql = "DELETE from users1 where id ='$id'";

$result = mysqli_query($connection,$sql);//point of execution


if ($result){

    //echo 'deleted successfully';
      header("location:view.php");
}
else{
    echo'Failed to delete';
}

?>