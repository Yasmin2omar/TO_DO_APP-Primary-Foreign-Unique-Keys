<?php

$host = "localhost";
$password = "";
$userName="root";
$database="to_do_app";
$conn=mysqli_connect($host,$userName,$password,$database);
if (!$conn){
    die("".mysqli_connect_error());
}
