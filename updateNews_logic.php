<?php
include 'connetionOnDatabase.php';

if($connetion->error == false){
  if(isset($_POST["update_news"])){

    $id     = $_POST["news_id"];
    $title  = $_POST["new_title"];
    $cat_id = $_POST["new_category_id"];
    $details= $_POST["new_details"];

    $imageSet = "";
    if(isset($_FILES["new_image"]) && $_FILES["new_image"]["error"] == 0){
      $ext = pathinfo($_FILES["new_image"]["name"], PATHINFO_EXTENSION);
      $imageName = "img_".time().".".$ext;
      move_uploaded_file($_FILES["new_image"]["tmp_name"], "uploads/".$imageName);
      $imageSet = ", image='$imageName'";
    }

    $sql = "UPDATE news
            SET title='$title', category_id='$cat_id', details='$details' $imageSet
            WHERE id='$id'";
    $result = $connetion->query($sql);

    if($result == true){
      header("Location: viewNews.php?updated=true");
      exit;
    } else {
      echo "Faile";
    }
  }
}
