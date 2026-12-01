<?php
include './config.php';
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $sql = "DELETE FROM user WHERE id={$id}";
  $result = $conn->query($sql);
  if($result){
    header('location: index.php');
    echo "<script>alert('user with id={$id} was deleted successfully')</script>";
    exit();
  }
}

?>