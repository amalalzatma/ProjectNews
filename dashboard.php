<?php
session_start();
$name = isset($_SESSION["authUser"]["name"]) ? $_SESSION["authUser"]["name"] : "user";
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>dashboard</title></head>
<body>
<center>
  <h1>Hello <?php echo $name; ?> in dashboard</h1>
  <a href="addCategory_ui.php">add category</a> |
  <a href="viewCategories.php">view categories</a> |
  <a href="addNews_ui.php">add news</a> |
  <a href="viewNews.php">view news</a> |
  <a href="viewDeletedNews.php">view deleted</a> |
  <a href="logout.php">logout</a>
</center>
</body>
</html>
