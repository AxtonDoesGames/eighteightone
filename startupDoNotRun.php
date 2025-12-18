<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if($_POST["deleteAccount"]=="yeah" and $_POST["deleteAccPassword"]==$_SESSION["password"]){
            if (isset($_SERVER['HTTP_COOKIE'])){
                $cookies=explode(';',$_SERVER['HTTP_COOKIE']);
                foreach($cookies as $cookie){
                    $parts=explode('=', $cookie);
                    $name=trim($parts[0]);
                    setcookie($name,'',time()-1000);
                    setcookie($name,'',time()-1000,'/');
                }
            }
            setcookie("loggedIn",false,time()+(86400 * 30),"/");
            setcookie("loggedInAs","Guest",time()+(86400 * 30),"/");
        }else{
            header("Location: accountDelete.php");
        }
    }else{
        if(isset($_COOKIE["loggedIn"])){
            if(!$_COOKIE["loggedIn"]){
                setcookie("loggedIn",false,time()+(86400 * 30),"/");
                setcookie("loggedInAs","Guest",time()+(86400 * 30),"/");
            }
        }else{
            setcookie("loggedIn",false,time()+(86400 * 30),"/");
            setcookie("loggedInAs","Guest",time()+(86400 * 30),"/");
        }
    }
    header("Location: home.php");
?>