<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>register</title>
</head>
<body>
<center>
  <h1>Hello in register page</h1>
  <form action="createAccount_user_logic.php" method="post">
    <label>name</label><br>
    <input type="text" name="name"><br><br>

    <label>email</label><br>
    <input type="email" name="email"><br><br>

    <label>password</label><br>
    <input type="password" name="password"><br><br>

    <input type="submit" name="create_account" value="create_account">
  </form>
  <p><a href="login_ui.php">Go to login</a></p>
</center>
</body>
</html>
