<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>update news</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<center>
  <h1>Hello in update news page</h1>
</center>

<center>
  <form action="updateNews_logic.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="news_id" value="<?php echo $_GET['id']; ?>">

    <input type="text" name="new_title" placeholder="title">
    <br><br>

    <input type="text" name="new_category_id" placeholder="category id">
    <br><br>

    <textarea name="new_details" rows="5" cols="40" placeholder="details"></textarea>
    <br><br>

    <input type="file" name="new_image">
    <br><br>

    <input type="submit" name="update_news" value="update news">
  </form>
</center>
</body>
</html>
