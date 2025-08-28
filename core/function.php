<?php
session_start();
function setMessege($type,$messege){
    $_SESSION['messege']=[
        'type' => $type,
        'messege'=>$messege
    ];
}
function showMessege(){
    if(isset($_SESSION['messege'])){
        $type=$_SESSION['messege']['type'];
        $messege=$_SESSION['messege']['messege'];
        echo"<div class='alert alert-$type'>$messege</div>";
        unset($_SESSION['messege']);
    }
}
function saveTask($content ,$conn){
    $sql= "INSERT INTO `tasks` (content , created_at) VALUES('$content',NOW())";
    mysqli_query($conn,$sql);
}
function showTasks($conn){
    $sql="SELECT * FROM `tasks`";
    $result=mysqli_query($conn,$sql);
    return $result;
}
function showTask($conn,$id){
    $sql="SELECT content ,id FROM `tasks` where id =$id";
    $result=mysqli_query($conn,$sql);
    return $result;
}
function updateTask($new_task ,$id,$conn){
    $sql="UPDATE `tasks` set content = '$new_task' where id=$id";
    $result=mysqli_query($conn,$sql);
    return $result;
}
function deleteTask($conn,$id){
    $sql="DELETE  FROM `tasks` where id=$id";
    mysqli_query($conn,$sql);
}