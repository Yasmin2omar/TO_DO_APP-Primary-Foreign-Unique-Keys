<?php
include_once(__DIR__."/../db_connection.php");
include_once(__DIR__."/../core/function.php");
if($_SERVER['REQUEST_METHOD']=="GET"){
   $id= $_GET['delete'];
   deleteTask($conn,$id);
    setMessege("success","Task was deleted");
   header("location: ../index.php");
   exit;
}