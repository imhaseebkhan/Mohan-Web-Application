<?php

//Getting data in variable

$name= $_POST ["name"];
$cpr = $_POST["cpr"];
$satisfaction = $_POST["satisfaction"];
$color = $_POST["color"];
$username = $_POST["username"];
$country = $_POST["country"];

$page=<<<page

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="newstyle.css">
</head>
<body>
    <header>
        <h1>You Entered Following Data</h1>
    </header>

<section>


page;
echo $page;

for($i=0; $i<=12; $i++)
{
 echo" 
<div>
<p>Name : $name</p>
<p>CPR : $cpr</p>
<p>Satisfaction : $satisfaction</p>
<p>Color : $color</p>
<p>Username : $username</p>
<p>Country : $country</p>

</div>
"; 
}
echo "</section>
        
</body>
</html>

";