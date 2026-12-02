<?php

include_once('connection.php');

if(isset($_POST['update'])){
    $id=$_POST['id'];
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="udate user set username=:username,password=:password where id=:id";

    $sqlQuery=$conn->prepare($sql);
    $sqlQuery->bindParam(':username',$username);
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->execute();
    echo "data save syccessfully";
}


?>