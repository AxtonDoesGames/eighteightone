<?php 
  if(isset($_COOKIE["loggedIn"])){
    if($_COOKIE["loggedIn"]){
      header("Location: accountPage.php");
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>login (gb17)</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="gurgerburger17.png">
  </head>
  <body>
    <p id="titleText">login (gb17)</p><hr><br>
    <a href="chat.php">
      <button id="topButton">Chat</button>
    </a>
    <a href="settings.php">
      <button id="topButton">Settings</button>
    </a>
    <a href="login.php">
      <button id="topButton">Account</button>
    </a><br><br>
    <form action="loginScript.php" method="post">
      <p id="loginText">Username - <input type="text" name="username" class="loginInput" required></p>
      <p id="loginText">Password - <input type="password" name="password" class="loginInput" maxlength="99"></p>
      <button type="submit" id="defaultButton" formmethod="post" formaction="loginScript.php">Login</button>
      <input type="reset" id="defaultButton">
    </form>
    <p id="loginText">Don't have an account? <a href="register.php">Register</a></p>
  </body>
</html>