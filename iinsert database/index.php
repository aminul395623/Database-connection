<?php
$servername = 'localhost';
$username   = 'root';
$password   = '6257';
$dbname     = 'mydb';

//conect database
$connection = mysqli_connect($servername,$username,$password,$dbname);
if(!$connection){
    die  ("Database not connect". mysqli_connect_error());
}

//insert data form table
$insert_query = "INSERT INTO user_info(Name, Email) VALUES 
('Aminul islam','aminul9@gmail.com')";
$result = mysqli_query($connection,$insert_query);
if ($result){
    echo "database connect";
}

?>