<?php
$user = "root" ;
$pass = "" ;
$db = new PDO("mysql:host=127.0.0.1;dbname=mydb;", $user, $pass);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


?>
