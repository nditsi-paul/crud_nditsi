<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "student";

$conn = new mysqli($host,$user,$pass,$dbname);

if(!$conn){
  echo "<script>alert('Fail to connnect to database');</script>";
}