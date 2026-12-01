<?php
include './config.php';

$sql = "SELECT * FROM user";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>User Management</title>
</head>
<body>

<div class="container">
  <a href="./add.php"><button>Add Student</button></a><br><br>
  <table>
    <thead>
      <tr>
        <td>ID</td>
        <td>NAME</td>
        <td>EMAIL</td>
        <td>MOBILE</td>
        <td>PASSWORD</td>
        <td colspan="2">ACTION</td>
      </tr>
    </thead>
    <tbody>
      <?php if($result->num_rows>0):?>
        <?php 
        while($row = $result->fetch_assoc()){
          echo "<tr>
              <td>".htmlspecialchars($row['id'])."</td>
              <td>".htmlspecialchars($row['name'])."</td>
              <td>".htmlspecialchars($row['email'])."</td>
              <td>".htmlspecialchars($row['mobile'])."</td>
              <td>".htmlspecialchars($row['password'])."</td>
              <td><a href='edit.php?id=".htmlspecialchars($row['id'])."' class='edit'>Edit</a></td>
              <td><a href='delete.php?id=".htmlspecialchars($row['id'])."' class='delete'>Delete</a></td>
              </tr>";
          }    
          ?>
    <?php endif;?>
  </tbody>
  </table>
</div>
  
</body>
</html>