<?php
$id = $_GET['id'];

include './config.php';
$sql = "SELECT * FROM user WHERE id={$id}";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Update User</title>
</head>
<body>
  <div class="container">
    <a href="./index.php"><button>Back to List</button></a>
  </div>

  <form action="./submit.php" method="post">
    <div class="id">
      <input type="hidden" name="id" value="<?php echo $id;?>">
    </div>

    <h2>Update User Info</h2>
    
    <div class="form_group">
      <label for="name">Name: </label>
      <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($row['name']);?>" required>
    </div>

    <div class="form_group">
      <label for="email">Email :</label>
      <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($row['email']);?>" required>
    </div>

    <div class="form_group">
      <label for="number">Number :</label>
      <input type="text" name="number" id="number" value="<?php echo htmlspecialchars($row['mobile']);?>" required>
    </div>

    <div class="form_group">
      <label for="password">Password: </label>
      <input type="text" name="password" id="password" value="<?php echo htmlspecialchars($row['password']);?>" required>
    </div>

    <div class="form_group" id="btn">
      <input type="reset" value="Reset">
      <input type="submit" name="uppUser" value="Submit"></div>
  </form>
</body>
</html>