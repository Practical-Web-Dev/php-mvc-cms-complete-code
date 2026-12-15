<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

  <!-- Register -->

  <main class="register">
    <div class="container">
      <div class="register-form-container">
        <h1 class="register-heading">Create account</h1>
        <p class="post-p register-intro-p">Create an account to start writing.</p>

        <?php

        if ($error_message !== '') {
          echo '<p class="post-p-error error">**' . $error_message . '</p>';
        }

        ?>

        <form method="POST" class="register-form">
          <div class="register-input-container">
            <label class="register-label" for="name">Name</label>
            <input type="text" id="name" name="name" class="regsiter-input" placeholder="Your name" >
          </div>
          <div class="register-input-container">
            <label class="register-label" for="email">Email address</label>
            <input type="text" id="email" name="email" class="regsiter-input" placeholder="you@example.com" >
          </div>
          <div class="register-input-container">
            <label class="register-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="regsiter-input" placeholder="********" >
          </div>
          <div class="register-input-container">
            <label class="register-label" for="confirm-password">Confirm Password</label>
            <input type="text" id="confirm-password" name="confirm_password" class="regsiter-input"
              placeholder="********">
          </div>
          <button class="nav-login-link register-btn" type="submit">Create account</button>
        </form>

        <p class="post-p register-login-p">Already have an account?
          <a class="post-link" href="index.php?page=login">Log in</a>
        </p>
      </div>
    </div>
    <div class="register-back-container">
      <a class="post-link" href="index.html">&larr; Back to blog</a>
    </div>
  </main>

  <!-- Register End -->

  <?php

//Display the shared header before homepage content
require __DIR__ . '/footer.php';

?>