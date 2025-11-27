<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="css/bootstrap.min.css" type="text/css" rel="stylesheet">
        <script src="jquery-3.7.1.min.js" type="text/js"></script>
        <script src="js/bootstrap.min.js" ></script>
  <title>Login Page</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-container {
      background: #fff;
      padding: 30px;
      border-radius: 9px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      width: 330px;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 8px;
      margin: 9px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .login-container button {
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 3px;
      cursor: pointer;
      font-size: 16px;
    }
    .login-container button:hover {
      background-color: #45a049;
    }
    .login-container a {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #007BFF;
      text-decoration: none;
    }
    .login-container a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
  <center> 
     <?php
    session_start();
    if(isset($_SESSION['error'])){
      echo"<p style='color:red;'>".$_SESSION['error']."</p>";
      unset($_SESSION['error']);
    }
    ?>
    </center>
    <h2>Login</h2>
    <form action="login.php" method="POST">
      
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">

    </form>
    
  </div>
</body>
</html>