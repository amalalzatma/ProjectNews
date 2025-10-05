<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<center>
  <h1>Hello in login page</h1>
  <form action="login_logic.php" method="post">
    <label>email</label><br>
    <input type="email" name="email"><br><br>

    <label>password</label><br>
    <input type="password" name="password"><br><br>

    <input type="submit" name="login" value="login">
  </form>
  <p><a href="register_ui.php">Create account</a></p>
</center>
</body>
</html>
