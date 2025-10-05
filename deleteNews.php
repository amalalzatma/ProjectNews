<?php
include 'connetionOnDatabase.php';

if($connetion->error == false){
  if(isset($_GET["id"])){
    $id = $_GET["id"];

    $sql = "UPDATE news SET status='deleted' WHERE id = '$id'";
    $result = $connetion->query($sql);

    if($result == true){
      header("Location: viewNews.php?deleted=true");
      exit;
    } else {
      echo "Faile";
    }
  }
}
