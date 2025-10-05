<?php
include 'connetionOnDatabase.php';
$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = $connetion->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>view categories</title></head>
<body>

<?php if(isset($_GET["created"]) && $_GET["created"]=="true"){ echo "<h2>created</h2>"; } ?>

<table border="1px" width="100%">
  <tr>
    <th>#</th>
    <th>name</th>
  </tr>

  <?php
  if($result && $result->num_rows != 0){
    while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $row["id"] ?></td>
        <td><?php echo $row["name"] ?></td>
      </tr>
  <?php } } ?>

</table>
<p><a href="addCategory_ui.php">add category</a></p>
</body>
</html>
