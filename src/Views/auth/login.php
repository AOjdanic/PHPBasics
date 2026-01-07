<?php
$errors = [];
?>

<!DOCTYPE html>
<html>
  <head>
    <title>PHP LOGIN</title>
  </head>

  <body>
    <form method="post" action="/login">
      <input type='text' name="username" placeholder="enter your name" />
        <?php if (isset($errors['username'])): ?>
          <p><?= $errors['username'] ?></p>
        <?php endif; ?>

        <input type='password' name="password" placeholder="enter your password" />

        <?php if (isset($errors['password'])): ?>
          <p><?= $errors['password'] ?></p>
        <?php endif; ?>

        <button>Submit</button>
    </form>
  </body>
</html>
