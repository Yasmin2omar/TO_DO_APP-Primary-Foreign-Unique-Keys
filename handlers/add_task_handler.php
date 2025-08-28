<?php
include_once("../core/validation.php");
include_once("../core/function.php");
include_once("../db_connection.php");
if($_SERVER['REQUEST_METHOD']=="POST"){
    $content=$_POST['title'];
    $error=validateRequired($content);
    if(!empty($error)){
        setMessege("danger",$error);
        header("location: ../index.php");
        exit;
    }else{
        saveTask($content,$conn);
        setMessege("success","Task was added");
        header("location: ../index.php");
        exit;
    }
    
}
mysqli_close($conn);