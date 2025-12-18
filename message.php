<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $username=$_COOKIE["loggedInAs"];
        $message=addslashes($_POST["messageText"]);
        $dbServer="localhost";
        $dbUser="root";
        $dbPass="";
        $dbName="eighteightone";
        $conn=mysqli_connect($dbServer,$dbUser,$dbPass,$dbName);
        mysqli_query($conn,"insert into messages values('','$username','$message')");
        header("Location: chat.php");
    }
?>