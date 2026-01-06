<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
</head>
<body>
  <form action="login_logic.php" method="post">
    <div>
      <label>email</label>
      <input type="email" name="email" required />
    </div>

    <div>
      <label>password</label>
      <input type="password" name="password" required />
    </div>

    <button type="submit" name="login">login</button>
  </form>

  <p><a href="register_ui.php">Go to Register</a></p>
</body>
</html>
