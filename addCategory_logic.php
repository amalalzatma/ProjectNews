<?php
include 'connetionOnDatabase.php';

if($connetion->error == false){
  if(isset($_POST["add_category"])){
    $name = $_POST["name"];

    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    $result = $connetion->query($sql);

    if($result == true){
      header("Location: viewCategories.php?created=true");
      exit;
    }else{
      echo "Faile";
    }
  }
}
