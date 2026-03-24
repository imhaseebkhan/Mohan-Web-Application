<?php
require_once 'dbconnection.php';



//Getting data in variable

$name= $_POST ["name"];
$email = $_POST["email"];
$dept = $_POST["dept"];
$country = $_POST["country"];

//Prepare the Query
$sql = "INSERT INTO students (name, email, department, country)

VALUES(:name, :email, :dept, :country)";


//Bind the query with parameters and execute the query


$stmt = $pdo->prepare($sql);


$stmt->execute([

':name' =>$name,
':email'=>$email,
':dept' =>$dept,
':country' =>$country
]);


echo "Record Inserted Successfully";
header("location: index.html");

 



