<?php
session_start();
include("connection.php");
if(isset($_POST['submit'])){
    $username = $_POST['user'];
    $password = $_POST['pass'];

    $sql = "SELECT * FROM login WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn,$sql);

    if (mysqli_num_rows($result)>0){
        $_SESSION['username'] = $username;
        header("location: dashboard.php");
        exit();
    }else{
        echo "<script>alert('Invalid username or password'); window.location.href='index.php';</script>";
    }
}
