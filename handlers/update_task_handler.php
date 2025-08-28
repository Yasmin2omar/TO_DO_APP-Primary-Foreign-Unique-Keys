<?php
include_once(__DIR__."/../db_connection.php");
include_once(__DIR__."/../core/function.php");
if($_SERVER['REQUEST_METHOD']=="GET"){
    $id=$_GET['update'];
    $result1=showTask($conn,$id);
    
}

if($_SERVER['REQUEST_METHOD']=="POST"){
        $new_task=$_POST['title'];
        $id=$_POST['id'];
        $result2=updateTask($new_task,$id,$conn);
        setMessege("success","Task was updated");
        header("location: ../index.php");
        exit;
    }
        