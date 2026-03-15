<?php
$conn = mysqli_connect("localhost", "username", "password");
if (!$conn){
    die (
        "Connectiion failed ".mysqli_connect_error()
    );
}

 
?>