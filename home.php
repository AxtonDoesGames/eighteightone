<?php session_start(); ?>
<!DOCTYPE html>
<html>
  <head>
    <title>gurger burger 17</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="gurgerburger17.png">
  </head>
  <body>
    <p id="titleText">gurger burger 17</p><hr><br>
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
          echo"<p id='loggedinText'>Logged in as {$_COOKIE["loggedInAs"]}!</p>";
        }else{
          echo"<p id='loggedinText'>Not logged in.</p>";
        }
      }else{
        echo"<p id='loggedinText'>Not logged in.</p>";
      }
    ?>
  </body>
</html>