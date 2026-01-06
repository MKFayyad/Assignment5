<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register</title>
</head>
<body>
  <form action="register_logic.php" method="post">
    <div>
      <label>username</label>
      <input type="text" name="username" required />
    </div>

    <div>
      <label>email</label>
      <input type="email" name="email" required />
    </div>

    <div>
      <label>password</label>
      <input type="password" name="password" required />
    </div>

    <button type="submit" name="register">register</button>
  </form>

  <p><a href="login_ui.php">Go to Login</a></p>
</body>
</html>
