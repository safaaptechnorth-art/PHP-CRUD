<?php
session_start();
include("dbconnection.php");

$userotp = $_POST['otp'];

if($_SESSION["otp"] == $userotp){

    // insert indb
    $username = $_SESSION["username"];
    $email = $_SESSION["email"];
    $password = $_SESSION["password"];

    $query = "INSERT INTO users (username, email, password) VALUES ('$username' ,'$email' ,'$password')";

    $run = mysqli_query($connection, $query);

    if($run){
        unset($_SESSION["otp"]);
        echo "<script>alert('singup sucessfull now you can login')
        window.location.href = 'login.php'
        </script>";

}else{
    echo "<script>alert('invalid otp')
    window.location.href = 'verify_otp.php'
    </script>";
}
}






?>