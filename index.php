<?php
    include ("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form">
        <h1>Log in</h1>
        <form name="form" action="login.php" method="post">
         <label for="username">User name</label>
         <input type="text" id="user" name="user" placeholder="username"><br><br>

         <label for="password">Password</label>
         <input type="password" id="pass" name="pass" placeholder="password"><br><br>

         <input type="submit" name="submit" id="btn" value="login">
        </form>
    </div>
</body>
</html>