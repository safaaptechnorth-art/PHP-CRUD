<?php
session_start();
session_destroy();

// echo "<script>
// alert('logged out, sucessfully)
// window.location.href = 'login.php'
// <?script>";

header("location ; login.php");

?>