<?php 
  if(isset($_COOKIE["loggedIn"])){
    if($_COOKIE["loggedIn"]==true){
      header("Location: accountPage.php");
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>register (gb17)</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="gurgerburger17.png">
  </head>
  <body>
    <p id="titleText">register (gb17)</p><hr><br>
    <a href="chat.php">
      <button id="topButton">Chat</button>
    </a>
    <a href="settings.php">
      <button id="topButton">Settings</button>
    </a>
    <a href="login.php">
      <button id="topButton">Account</button>
    </a><br><br>
    <form action="registerScript.php" method="post">
      <p id="loginText">Username - <input type="text" name="username" class="loginInput" maxlength="20" required></p>
      <p id="loginText">Password - <input type="password" name="password" class="loginInput" maxlength="99"></p>
      <button type="submit" id="defaultButton" formmethod="post" formaction="registerScript.php">Register</button>
      <input type="reset" id="defaultButton"><br>
    </form>
    <p id="loginText">Already have an account? <a href="login.php">Login</a></p>
  </body>
</html>