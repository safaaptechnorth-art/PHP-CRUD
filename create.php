<?php
session_start();
if(!isset($_SESSION["logged_in"])){
    header("location:login.php");
}
?>
include('dbconnection.php');
if (isset($_POST["submitbtn"])) {
    $name =  $_POST["name"];
    $gender =  $_POST["gender"];
    $age =  $_POST["age"];
    $class =  $_POST["class"];

    $image = $_FILES["image"];
    $image_name = $image["name"];
    $image_tmp_name = $image["tmp_name"];


    // print_r($image);
    // echo $image_name;
    // echo $image_tmp_name;

    $folder = "images/";

    $image_path = $folder . $image_name;

    echo $name . "<br>";
    echo $gender . "<br>";
    echo $age . "<br>";
    echo $class . "<br>";
    echo $image_path;

    $query = "INSERT INTO student (name, gender, age, class, image_path) 
            VALUES 
            ('$name','$gender','$age','$class','$image_path')";

    $run =  mysqli_query($connection, $query);

    if($run){
        // query executes
        move_uploaded_file($image_tmp_name, $image_path);
        echo "<script>alert('Data Inserted')
        window.location.href = 'read.php'
        </script>";
    }else{
        // query not executes
        echo "<script>alert('Data Not Inserted') </script>";
    }
}
