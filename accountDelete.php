<?php session_start(); ?>
<html>
    <head>
        <title>delete account (gb17)</title>
        <link rel="stylesheet" href="styles.css">
        <link rel="icon" type="image/x-icon" href="gurgerburger17.png">
    </head>
    <body>
        <p id="titleText">delete account (gb17)</p><hr><br>
        <a href="chat.php">
        <button id="topButton">Chat</button>
        </a>
        <a href="settings.php">
        <button id="topButton">Settings</button>
        </a>
        <a href="login.php">
        <button id="topButton">Account</button>
        </a><br><br>
        <?php
            if(isset($_COOKIE["loggedIn"])){
                if($_COOKIE["loggedIn"]){
                echo"<p id='loginText'>Logged in as {$_COOKIE["loggedInAs"]}!</p>";
                }else{
                echo"<p id='loginText'>Not logged in.</p>";
                }
            }else{
                echo"<p id='loginText'>Not logged in.</p>";
            }
        ?>
        <form action="startupDoNotRun.php" method="post">
            <p id="loginText">Are you sure you want to delete your account?<p>
            <input type="radio" id="yes" name="deleteAccount" value="yeah">
            <label id="loginText" for="html">yeah</label>
            <input type="radio" id="no" name="deleteAccount" value="nah">
            <label id="loginText" for="css">nah</label><br>
            <p id="loginText">Enter password - <input type="password" name="deleteAccPassword" class="loginInput" minlength="8"></p>
            <button type="submit" id="defaultButton" formmethod="post" formaction="startupDoNotRun.php">Delete account (permanent!)</button>
        </form>
    </body>
</html>