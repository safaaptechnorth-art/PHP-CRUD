<?php
include("config.php");
$connection = mysqli_connect($db_host,$db_username,$db_password, $db_name);
if($connection){
    echo "Connection Successfull <br>";
}

?>