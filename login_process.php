<?php
session_start();
include("dbconnection.php");

$email = $_POST["email"];
$password = $_POST["password"];

$query_select = "SELECT * FROM users WHERE email = '$email'";
$row = mysqli_query($connection, $query_select);

if(mysqli_num_rows($row) > 0) {
    // user exit
}else{
    // user not exit 
    $data = mysqli_fetch_assoc($row);

    if(password_verify( $password, $data["password"]) ) {
        // user login
        // create session
        $_SESSION["user_id"] = $data["id"];
        $_SESSION["username"] = $data["username"];
        $_SESSION["email"] = $data["email"];
        $_SESSION["logged_in"] = true;

        // user redirect index.php

        echo   "<script>('login sucessful')
        window.location.href = 'index.php'
        </script>";

    }else{
        "<script>('user not found, invalid password!')
    window.location.href = 'login.php'
    </script>";
    }

    echo"<script>('user not found, kindly rejister!')
    window.location.href = 'singup.php'
    </script>";
}