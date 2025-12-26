<?php
function connectdb(){
    $host = "localhost";
    $user = "root";
    $pwd =  "";
    $db = "msfarm";
    $con = mysqli_connect($host, $user, $pwd, $db);
    if(!$con){
          echo "connection error";
    }
    return $con;
}
?>