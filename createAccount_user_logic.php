<?php
include 'connetionOnDatabase.php';

if($connetion->error == false){
  if(isset($_POST["create_account"])){

    $name  = $_POST["name"];
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $sql = "INSERT INTO users(name,email,password) VALUES ('$name','$email','$pass')";
    $result = $connetion->query($sql);

    if($result == true){
      header("Location: login_ui.php");
      exit;
    }else{
      echo "Faile";
    }
  }
}
