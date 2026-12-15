<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

  <main class="manage-posts create-post">
    <div class="container">
      <a href="index.php?page=manage" class="post-link">&larr; Back to posts</a>
      <h1 class="showcase-heading">Create post</h1>
      <p class="showcase-p">Share your next idea</p>

      <?php
      //Show a message above the form when the controller sends an error
      if ($error_message !== '') {
        echo '<p class"post-p error">' . $error_message . '</p>';
      }
      ?>

      <form class="register-form register-form-container" action="index.php?page=create" method="POST">
        <div class="register-input-container">
          <label class="register-label" for="title">Post title</label>
          <input class="regsiter-input" type="text" id="title" name="title" placeholder="Enter a title" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="register-input-container">
          <label class="register-label" for="content">Post content</label>
          <textarea class="regsiter-input" name="content" id="content" rows="10" placeholder="Write your post here..."
            ><?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        <div class="post-actions create-post-actions">
          <button class="nav-login-link new-post-btn" type="submit">Publish post</button>
          <a class="nav-login-link" href="index.php?page=manage">Cancel</a>
        </div>
      </form>
    </div>
  </main>

  <!-- Footer -->

  <?php

//Display the shared header before homepage content
require __DIR__ . '/footer.php';

?>