<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Add User</title>
</head>
<body>
  <div class="container">
    <a href="./index.php"><button>Back to List</button></a>
  </div>
    
  <form action="./submit.php" method="post">
    <h2>Input Student Info</h2>
    
    <div class="form_group">
      <label for="name">Name: </label>
      <input type="text" name="name" id="name" required>
    </div>

    <div class="form_group">
      <label for="email">Email :</label>
      <input type="text" name="email" id="email" required>
    </div>

    <div class="form_group">
      <label for="number">Number :</label>
      <input type="text" name="number" id="number">
    </div>

    <div class="form_group">
      <label for="password">Password: </label>
      <input type="text" name="password" id="password" required>
    </div>

    <div class="form_group" id="btn">
      <input type="reset" value="Reset">
      <input type="submit" name="addUser" value="Submit"></div>
  </form>
</body>
</html>