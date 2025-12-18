<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IoT Energy Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

<div class="login-wrapper">

  <div class="login-glow"></div>

  <div class="login-card">
    <h1>IoT Energy</h1>
    <?php if(isset($_GET['error'])){ ?>
  <div class="error-msg">
    ❌ Username atau password salah
  </div>
<?php } ?>

    <p>Smart Energy Monitoring System</p>

    <form action="auth.php" method="POST">
      <input type="text" name="user" placeholder="Username" required>
      <input type="password" name="pass" placeholder="Password" required>
      <button type="submit">ACCESS DASHBOARD</button>
    </form>
  </div>

</div>

</body>
</html>
