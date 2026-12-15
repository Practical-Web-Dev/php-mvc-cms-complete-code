<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

  <!-- Register -->

  <main class="register">
    <div class="container">
      <div class="register-form-container">
        <h1 class="register-heading">Admin Login</h1>
        <p class="post-p register-intro-p">Sign in to manage your posts.</p>

        <?php

        //If the session has a user ID, this browswe is signed in
        $user_is_signed_in = isset($_SESSION['user_id']);

        //Give us an empty string if we have no errors to show
        $login_error_is_empty = $error_message === '';

        //Show the success message when both checks are true
        if ($user_is_signed_in && $login_error_is_empty) {
          //Print the success message above the form
            echo "<p class='post-p'>You are signed in.</p>";
        }

        ?>

      <?php
      //Show the error message above the form if the controller sends me
      if ($error_message !== '') {
        echo "<p class='post-p error'>" . $error_message . "</p>";
      }
      ?>

        <form method="POST" class="register-form">
          <div class="register-input-container">
            <label class="register-label" for="email">Email address</label>
            <input type="email" id="email" name="email" class="regsiter-input" placeholder="you@example.com" >
          </div>
          <div class="register-input-container">
            <label class="register-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="regsiter-input" placeholder="********" >
          </div>

          <button class="nav-login-link register-btn" type="submit">Login</button>
        </form>

        <p class="post-p register-login-p">Don't have an account?
          <a class="post-link" href="index.php?page=register">Register</a>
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