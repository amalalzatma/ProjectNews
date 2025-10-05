<?php
include 'connetionOnDatabase.php';

if($connetion->error == false){
  if(isset($_POST["login"])){
    $email    = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT id, name, email FROM users WHERE email = '$email' AND password = '$password' LIMIT 1";
    $result = $connetion->query($sql);

    if($result && $result->num_rows > 0){
      session_start();
      $u = $result->fetch_assoc();
      $_SESSION["authUser"] = ["id"=>$u["id"], "name"=>$u["name"]];
      echo "Login done";
      header("refresh:1; url=dashboard.php");
      exit;
    }else{
      echo "login failed";
    }
  }
}
