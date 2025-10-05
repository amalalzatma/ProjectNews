<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>add news</title>
</head>
<body>
<center>
  <h1>Hello in add news page</h1>

  <form action="addNews_logic.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="title"><br><br>

    <input type="text" name="category_id" placeholder="category id"><br><br>

    <textarea name="details" rows="5" cols="40" placeholder="details"></textarea><br><br>

    <input type="file" name="image"><br><br>

    <input type="submit" name="add_news" value="add news">
  </form>

  <p><a href="viewNews.php">view news</a></p>
</center>
</body>
</html>
