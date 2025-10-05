<?php
include 'connetionOnDatabase.php';
$sql = "SELECT n.id, n.title, c.name AS category, u.name AS author, n.image
        FROM news n
        JOIN categories c ON c.id = n.category_id
        JOIN users u ON u.id = n.user_id
        WHERE n.status='active'
        ORDER BY n.id DESC";
$result = $connetion->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>view news</title></head>
<body>

<?php
if (isset($_GET["deleted"]) && $_GET["deleted"]=="true"){ echo "<h2>deleted</h2>"; }
if (isset($_GET["created"]) && $_GET["created"]=="true"){ echo "<h2>created</h2>"; }
if (isset($_GET["updated"]) && $_GET["updated"]=="true"){ echo "<h2>updated</h2>"; }
?>

<table border="1px" width="100%">
  <tr>
    <th>#</th>
    <th>title</th>
    <th>category</th>
    <th>author</th>
    <th>image</th>
    <th>actions</th>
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
        <td>
          <a href="deleteNews.php?id=<?php echo $row['id'] ?>">delete</a> |
          <a href="updateNews.php?id=<?php echo $row['id'] ?>">update news</a>
        </td>
      </tr>
  <?php } } ?>

</table>

<p>
  <a href="addNews_ui.php">add news</a> |
  <a href="viewDeletedNews.php">view deleted</a>
</p>
</body>
</html>
