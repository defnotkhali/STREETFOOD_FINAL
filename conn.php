<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "kusina_kalsada"
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>
