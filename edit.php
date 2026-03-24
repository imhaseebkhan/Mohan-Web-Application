<?php

require_once 'dbconnection.php';

if(isset($_POST["name"]))
    
    {

     $id = $_POST["id"];
     $name = $_POST["name"];
     $email = $_POST["email"];
     $dept =  $_POST["dept"];
     $country = $_POST["country"];



     $sql = "UPDATE students SET name='$name', email='$email', department= '$dept', country = '$country' WHERE id = '$id'";

     $pdo->query($sql);

     header("location: show.php");


}







$id = $_GET["id"];

$sql = " SELECT * FROM students WHERE id= $id";
//-> is called objct operator


$stmt = $pdo->query($sql);
$row = $stmt->fetch();


?>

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



<fieldset>
<legend>Personal Information</legend>

    <form  method="post">

    <label for="name">Enter Your Name</label>
    <input type="text" id="name" placeholder="Your Name" name="name" value="<?php echo $row["name"] ?>">

    <label for="email">Enter Your Email</label>
    <input type="text" id="email" name="email" value="<?php echo $row["email"] ?>">

    <label for="dept">Enter Your Department</label>
    <input type="text" id="dept" name="dept" value="<?php echo $row["department"] ?>">


    <label for="country">Your Country</label>
    <input type="text" id="country" name="country" value="<?php echo $row["country"] ?>">

    <input type="hidden" name="id" value="<?php echo $row["id"] ?>">

    <br>

    <input type="submit" value="Update">

    

    
    

    </form>
    </fieldset>

</body>
</html>






