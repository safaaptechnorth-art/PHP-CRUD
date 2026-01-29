<?php
session_start();
if(!isset($_SESSION["logged_in"])){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Student Details</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Class</th>
            <th>Profile</th>
            <th>Actions</th>
        </tr>
        
 
    <?php
    include('dbconnection.php');

    $query = "SELECT * FROM student";
    $rows = mysqli_query($connection, $query); //rows -> format sql
    $total_rows = mysqli_num_rows($rows); //sql  form -> rows -> count


    // // sql format -> convert -> associative array (only one sql row)
    // $data = mysqli_fetch_assoc($rows); // associative array (1st row)
    // $data1 = mysqli_fetch_assoc($rows); // associative array (2nd row)

    // print_r($data);
    // print_r($data1);

    if($total_rows != 0){
        while($data = mysqli_fetch_assoc($rows)){
            // print_r($data);
            echo "<tr>
            <td>".$data["id"]."</td>
            <td>".$data["name"]."</td>
            <td>".$data["gender"]."</td>
            <td>".$data["age"]."</td>
            <td>".$data["class"]."</td>
            <td><img src = '".$data["image_path"]."' height='50' width='50' ></td>
            <td><a href='update.php?id=$data[id]'>Update</a> <a href='delete.php?id=$data[id]'>Delete</a></td>
            </tr>";
        }

    }else{
        echo "No Record Found";
    }



    ?>

</table>
<a href="form.php">Add Student</a>
<a href="logout.php">logout</a>
</body>
</html>