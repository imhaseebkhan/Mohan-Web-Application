<?php

$host = "localhost";
$dbname = "studentsdatabse";
$username= "root";
$password = "";

try{


$pdo = new PDO("mysql:host=$host; dbname=$dbname", $username, $password);

echo "Connected Succefully";



}
catch(PDOException $e)
{


echo "Connection Failed ".$e->getMessage();


}


