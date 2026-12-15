<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

<main class="manage-posts create-post">
  <div class="container">
    <a href="index.php?page=home" class="post-link">&larr; Back to posts</a>
    <h1 class="showcase-heading">Edit post</h1>
    <p class="showcase-p">Update your post below.</p>

    <!-- Show PHP Errors -->
    <?php
        if ($error_message !== '') {
       ?>

    <p class="post-p">
      <?php echo $error_message; ?>
    </p>

    <?php
      }
    ?>

    <form action="index.php?page=edit&amp;id=<?php echo $post['id']; ?>" method="POST"
      class="register-form register-form-container">
      <div class="register-input-container">
        <label class="register-label" for="title">Post title</label>
        <input class="regsiter-input" type="text" id="title" name="title"
          value="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter a title"
          required>
      </div>
      <div class="register-input-container">
        <label class="register-label" for="content">Post content</label>
        <textarea class="regsiter-input" name="content" id="content" rows="10" placeholder="Write your post here..."
          required><?php echo htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8'); ?></textarea>
      </div>
      <div class="post-actions create-post-actions">
        <button class="nav-login-link new-post-btn" type="submit">Save changes</button>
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