<?php

include "config/config.php";
 if (isset($_POST['register'])){
    $username= $_POST['username'];
    $email= $_POST("email");
    $passwoord = password_hash($password, PASSWORD_DEFAULT);
    $sql= "INSERT INTO user (username, email,password)
    VALUES ('$username', '$email', '$password')";
 }
?>