<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $username=$_POST["username"];
        $password=$_POST["password"];
        if(!empty($username)||!empty($password)){
            $dbServer="localhost";
            $dbUser="root";
            $dbPass="";
            $dbName="eighteightone";
            $conn=mysqli_connect($dbServer,$dbUser,$dbPass,$dbName);
            mysqli_query($conn,"insert into accountinfo values('','$username','$password')");
            header("Location: login.php");
        }
    }
?>