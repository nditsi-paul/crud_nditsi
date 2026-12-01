<?php
include './config.php';

$name = $email = $mobile = $password = $id = '';

if(isset($_POST['addUser'])){
  $name = $_POST['name']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['name']))) : "";
  $email = $_POST['email']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['email']))) : "";
  $mobile = $_POST['number']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['number']))) : "";
  $password = $_POST['password']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['password']))) : "";

  if(!empty($name) && !empty($email) && !empty($password)){
    $sql = "INSERT INTO user(name, email, mobile, password) VALUES('{$name}', '{$email}', '{$mobile}', '{$password}')";
    $result = $conn->query($sql);
    if($result){
      header('location: index.php');

      exit();
    }
  }


}

if(isset($_POST['uppUser'])){}
  $name = $_POST['name']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['name']))) : "";
  $email = $_POST['email']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['email']))) : "";
  $mobile = $_POST['number']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['number']))) : "";
  $password = $_POST['password']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['password']))) : "";
  $id = $_POST['id']? mysqli_real_escape_string($conn,stripslashes(trim($_POST['id']))) : "";

  if(!empty($name) && !empty($email) && !empty($password)){
    $sql = "UPDATE user SET name='{$name}', email='{$email}', mobile='{$mobile}', password='{$password}' WHERE id={$id}";
    $result = $conn->query($sql);
    if($result){
      header('location: index.php');
      exit();
    }
  }
?>