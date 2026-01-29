<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Update Student</h1>
    <?php
    include("dbconnection.php");

    $id =  $_GET['id'] ?? "";

    $query = "SELECT * FROM student WHERE id = '$id'";

    $row = mysqli_query($connection, $query);

    $data = mysqli_fetch_assoc($row);

    // print_r($data);
    // echo "<br>";

    // echo $data["id"];
    // echo $data["name"];
    // echo $data["gender"];
    // echo $data["age"];
    // echo $data["class"];
    // echo $data["image_path"];
    ?>
    <form action="update.php" method="post" enctype="multipart/form-data"><br>

        <input type="hidden" name="id" id="" value="<?php   echo $data["id"];?>"><br>

        <label for="">Student Name: </label>
        <input type="text" name="name" id="" value="<?php echo $data["name"]?>" >

        <br><br>

        <label for="">Student Gender: </label>
        <select name="gender" id="">
            <?php
            if($data["gender"]== "male"){
                echo "
                <option value='select'>Select Option</option>
                <option value='male' selected >Male</option>
                <option value='female'>Female</option>
                ";
            }else{
                echo "
                <option value='select'>Select Option</option>
                <option value='male' >Male</option>
                <option value='female' selected >Female</option>
                ";
            }
            ?>
        </select>

        <br><br>

        <label for="">Student Age: </label>
        <input type="number" name="age" id="" value="<?php echo $data["age"]?>">

        <br><br>

        <label for="">Student Class: </label>
        <input type="number" name="class" id="" value="<?php echo $data["class"]?>">

        <br><br>

        <label for="">Student Image: </label>
        <img src="<?php echo $data["image_path"]?>" alt="" height="50" width="50"> <br>

        <!-- input image: hidden image_path -->
        <input type="hidden" name="old_image_path" value="<?php echo $data["image_path"];?>">

        <input type="file" name="image" id="" >

        <br><br>

        <button type="submit" name="submitbtn">Update Student Profile</button>
    </form>
    <a href="logout.php">logout</a>
<?php
if(isset($_POST["submitbtn"])){
    $id = $_POST["id"];
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $age = $_POST["age"];
    $class = $_POST["class"];
    $profile_image = $_FILES["image"];


    $profile_image_name=$profile_image["name"];
    $profile_image_tmp_name=$profile_image["tmp_name"];

    $old_image_path = $_POST["old_image_path"];

    echo $id . "<br>";
    echo $name . "<br>";
    echo $gender . "<br>";
    echo $age . "<br>";
    echo $class . "<br>";
    

    print_r($profile_image);

    $folder = "images/";
    


    if(is_uploaded_file($profile_image_tmp_name)){
        //user new file upload

        // old file delete
        unlink($old_image_path);

        // new path create
        $new_image_path = $folder . $profile_image_name;

        // query update
        $query = "UPDATE student SET
        name = '$name',
        gender = '$gender',
        age = '$age',
        class = '$class',
        image_path = '$new_image_path'
        WHERE
        id = '$id'
        ";

        // query run
        $run = mysqli_query($connection, $query);

        if($run){
            // query execute
            move_uploaded_file($profile_image_tmp_name, $new_image_path);
            echo "<script>alert('Data Updated')
            window.location.href = 'read.php'
            </script>";
        }else{
            echo "<script>alert('Data Not Updated')</script>";
        }


    }else{
        // user not uploaded new file

         // query update
         $query = "UPDATE student SET
         name = '$name',
         gender = '$gender',
         age = '$age',
         class = '$class'
       
         WHERE
         id = '$id'
         ";
 
         // query run
         $run = mysqli_query($connection, $query);
 
         if($run){
             // query execute
             echo "<script>alert('Data Updated')
             window.location.href = 'read.php'
             </script>";
         }else{
             echo "<script>alert('Data Not Updated')</script>";
         }
 

        
    }
}


?>
</body>

</html>