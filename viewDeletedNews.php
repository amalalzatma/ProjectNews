<?php
include 'connetionOnDatabase.php';
$sql = "SELECT n.id, n.title, c.name AS category, u.name AS author, n.image
        FROM news n
        JOIN categories c ON c.id = n.category_id
        JOIN users u ON u.id = n.user_id
        WHERE n.status='deleted'
        ORDER BY n.id DESC";
$result = $connetion->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>deleted news</title></head>
<body>
<table border="1px" width="100%">
  <tr>
    <th>#</th>
    <th>title</th>
    <th>category</th>
    <th>author</th>
    <th>image</th>
  </tr>

  <?php
  if($result && $result->num_rows != 0){
    while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $row["id"] ?></td>
        <td><?php echo $row["title"] ?></td>
        <td><?php echo $row["category"] ?></td>
        <td><?php echo $row["author"] ?></td>
        <td>
          <?php if($row["image"]){ ?>
            <img src="uploads/<?php echo $row["image"] ?>" width="80">
          <?php } ?>
        </td>
      </tr>
  <?php } } ?>

</table>
<p><a href="viewNews.php">back</a></p>
</body>
</html>
