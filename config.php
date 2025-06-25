<?php

$host='localhost';
$db='ecommerce';
$username='root';
$password='';
$charset = 'utf8mb4';

try{
    $conn= mysqli_connect($host,$username,$password,$db);
    if(!$conn){
        die("connection failed:".mysqli_connect_error());
    }
}catch(Exception $e){
    echo "connection failed:".$e->getMessage();
}



