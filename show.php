<?php

require_once 'dbconnection.php';

//SQL Select Qury
$sql = "SELECT * FROM students";

//Execute the query
$stmt = $pdo->query($sql);


//Save rown in a new variable and make it associate array

$records = $stmt->fetchAll();



$page =<<<page

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <header>
        <a href="show.php">Display Records</a>
        <a href="index.html">Enter New Record</a>
    </header>
    <h1>Here are your details</h1>
    <table>

        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Country</th>
            <th>Action</th>

            
        </tr>

page;
        echo $page;
        foreach($records as $student)
          
            {
                echo" <tr>
            <td>$student[name]</td>
            <td>$student[email]</td>
            <td>$student[department]</td>
            <td>$student[country]</td>
            <td>

            <a href='delete.php?id={$student['id']}'>Delete</a>
            <a href='edit.php?id={$student['id']}'>Edit</a>

            </td>
            
            
        </tr>
        ";


         }

echo "</table>
        
</body>
</html>

";