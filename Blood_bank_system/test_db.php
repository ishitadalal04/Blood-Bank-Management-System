<?php

$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "",
    3307
);

if(!$conn){
    die("Connection Error: " . mysqli_connect_error());
}

echo "MySQL Connected Successfully";

?>