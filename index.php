<?php
//connect with server
$server='localhost';
$username='root';
$password='';
$conn=mysqli_connect($server,$username,$password);
if(!$conn){
    die("connection failed".mysqli_connect_error());
}
else{
    echo "connection successful";
}
//creating database
$sql='CREATE DATABASE IF NOT EXISTS registration';
if(mysqli_query($conn,$sql)){
    echo "database created successfully";
}
else{
    echo "error creating database".mysqli_error($conn);
}
//select a database
if(mysqli_select_db($conn,'registration')){
    echo "database selected successfully";
}
else{
    echo "error selecting database".mysqli_error($conn);
}
//create a table
$sql='CREATE TABLE IF NOT EXISTS student(name varchar(20),id varchar(20),mail varchar(20),course varchar(20))';
if(mysqli_query($conn,$sql)){
    echo "table created successfully";
}
else{
    echo "error creating table".mysqli_error($conn);
}
//inserting data into table
$sql='INSERT INTO student(name,id,mail,course) VALUES("'.$_POST['name'].'","'.$_POST['id'].'","'.$_POST['mail'].'","'.$_POST['course'].'")';
if(mysqli_query($conn,$sql)){
    echo "data inserted successfully";
}
else{
    echo "error inserting data".mysqli_error($conn);
}
?>