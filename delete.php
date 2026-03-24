<?php

require_once 'dbconnection.php';


$id = $_GET["id"];


$sql= "DELETE FROM students WHERE id = $id";

$pdo->query($sql);



header("location: show.php");

exit;