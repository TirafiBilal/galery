<?php
include("connect.php");

$user = $_POST["username"];
$pass = $_POST["password"];
if(!empty($_POST["username"] && $_POST["password"])){
$insert = $db->prepare("INSERT INTO users (user, password) VALUES (?,?)");
$insert->execute(["$user","$pass"]);

header("Location:login.php");
}else{
    header("Location:signup.php");
}
if($insert == true){
    $createtable = "CREATE TABLE $user (pic VARCHAR(255) NOT NULL)";
    $db->exec($createtable);
}

?>