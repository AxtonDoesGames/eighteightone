<?php
  session_start();
?>
<!DOCTYPE html>
<html>
  <head>
    <title>chat (gb17)</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="gurgerburger17.png">
  </head>
  <body>
    <p id="titleText">chat (gb17)</p><hr><br>
    <a href="chat.php">
      <button id="topButton">Chat</button>
    </a>
    <a href="settings.php">
      <button id="topButton">Settings</button>
    </a>
    <a href="login.php">
      <button id="topButton">Account</button>
    </a><br><br>
    <dl>
      <?php
        $dbServer="localhost";
        $dbUser="root";
        $dbPass="";
        $dbName="eighteightone";
        $conn=mysqli_connect($dbServer,$dbUser,$dbPass,$dbName);
        if(mysqli_connect_error()){
            die("Connect Error(". mysqli_connect_errno().")". mysqli_connect_error());
            header("Location: login.php");
        }else{
          $sql="SELECT id,username,message FROM messages";
          $result=mysqli_query($conn,$sql);
          $messageInfo=mysqli_fetch_all($result,MYSQLI_ASSOC);
          mysqli_free_result($result);
          mysqli_close($conn);
          for($i=0;$i<count($messageInfo);$i++){
            echo"<dt>{$messageInfo[$i]['username']}</dt>";
            echo"<dd>{$messageInfo[$i]['message']}</dd>";
          }
        }
      ?>
    <dl>
    <form action="message.php" method="POST">
      <input type="text" name="messageText" id="messageText" maxlength="1024" placeholder="say something here..." required>
      <button type="submit" id="messageButton" formmethod="post" formaction="message.php">➤</button>
    </form>
  </body>
</html>