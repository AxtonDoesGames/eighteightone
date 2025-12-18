<?php
    setcookie("loggedIn",false,time()+(86400 * 30),"/");
    setcookie("loggedInAs","Guest",time()+(86400 * 30),"/");
    header("Location: home.php");
?>