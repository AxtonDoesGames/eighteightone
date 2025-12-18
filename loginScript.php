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
            if(mysqli_connect_error()){
                die("Connect Error(". mysqli_connect_errno().")". mysqli_connect_error());
                header("Location: login.php");
            }else{
                $sql="SELECT id,username,password FROM accountInfo";
                $result=mysqli_query($conn,$sql);
                $accInfo=mysqli_fetch_all($result,MYSQLI_ASSOC);
                mysqli_free_result($result);
                mysqli_close($conn);
                print_r($accInfo);
                for($i=0;$i<count($accInfo);$i++){
                    if($username==$accInfo[$i]["username"]&&$password==$accInfo[$i]["password"]){
                        setcookie("loggedIn",true,time()+(86400 * 30),"/");
                        setcookie("loggedInAs",$accInfo[$i]["username"],time()+(86400 * 30),"/");
                    }
                }
                header("Location: home.php");
            }
        }else{
            header("Location: login.php");
        }
    }
?>