<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = mysql_real_escape_string($_POST['username']);
    $password = mysql_real_escape_string($_POST['password']);

  echo "Username entered is: ". $username . "<br/>";
  echo "Password entered is: ". $password;
  }
?>
