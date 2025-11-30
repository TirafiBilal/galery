<?php
include("connect.php");
session_start();
$table = $_SESSION["username"];
if(isset($_POST["pics"]) && !empty($_POST["pic"])){
    $GLOBALS["photo"] = $_POST["pic"];
    $insert = $db->prepare("INSERT INTO $table (pic) VALUES (?)");
$insert->execute(["$photo"]);
header("Location:select.php");  
}else{
    header("Location:select.php");
}




?>