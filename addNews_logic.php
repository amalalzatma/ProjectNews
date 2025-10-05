<?php
session_start();
include 'connetionOnDatabase.php';

$authId = isset($_SESSION["authUser"]["id"]) ? $_SESSION["authUser"]["id"] : 1;

if($connetion->error == false){
  if(isset($_POST["add_news"])){

    $title       = $_POST["title"];
    $category_id = $_POST["category_id"];
    $details     = $_POST["details"];
    $user_id     = $authId;

    $imageName = "";
    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == 0){
      $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
      $imageName = "img_".time().".".$ext;
      move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/".$imageName);
    }

    $sql = "INSERT INTO news (title, category_id, details, image, user_id, status)
            VALUES ('$title', '$category_id', '$details', '$imageName', '$user_id', 'active')";
    $result = $connetion->query($sql);

    if($result == true){
      header("Location: viewNews.php?created=true");
      exit;
    } else {
      echo "Faile";
    }
  }
}
