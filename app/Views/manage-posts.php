<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

<!-- Register -->

<main class="manage-posts">
  <div class="container">

    <div class="manage-posts-heading-container">
      <div>
        <h1 class="showcase-heading">Manage posts</h1>
        <p class="showcase-p">Write, edit, and publish your ideas.</p>
      </div>
      <a href="index.php?page=create" class="nav-login-link new-post-btn">+ New post</a>

    </div>

    <div class="posts-table-container">
      <table class="posts-table">
        <thead>
          <tr>
            <th scope="col">Post title</th>
            <th scope="col">Published</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          //Show an error if the model could not load the posts
          if ($posts === null) {
          ?>
          <tr>
            <td colspan="3">Could not load your posts...</td>
          </tr>
          <?php
          //Show an empty message if the writer has zero posts
          } else if (count($posts) === 0) {

          ?>
          <tr>
            <td colspan="3">The user hasn't published any posts yet...</td>
          </tr>
          <?php
          } else {
            //Draw one table row for each post the controller gave us
            foreach ($posts as $post) {
              $timestamp = strtotime($post['created_at']);
              $published_date = date('M j, Y', $timestamp);
              $date_for_html = date('Y-m-d', $timestamp);
            

            ?>
          <tr>
            <!-- Show the saved title as plain text. -->
            <th>
              <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
            </th>
            <td>
              <time class="post-date" datetime="<?php echo $date_for_html; ?>">
                <?php $published_date; ?>
              </time>
            </td>
            <td>
              <div class="post-actions">
                <a href="index.php?page=edit&amp; id=<?php echo $post['id']; ?>" class="post-link">Edit</a>
                <!-- Delete Form Start -->
                <form action="index.php?page=delete" method="POST"
                  onsubmit="return confirm('Delete this post permanently?');">
                  <input type="hidden" name="id" value="<?php echo (int) $post['id'];?>">
                  <input type="hidden" name="delete_token" value="<?php echo $delete_token;?>">
                     <button type="submit" class="post-link">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php
          }
            }
          ?>
        </tbody>
      </table>
    </div>
    <?php
    if ($posts !== null) {
      $post_count = count($posts);
      ?>
    <p class="post-p post-count">Posts:
      <?php echo $post_count ?>
    </p>
    <?php
  }
    ?>
  </div>
</main>

<!-- Register End -->


<?php

//Display the shared header before homepage content
require __DIR__ . '/footer.php';

?>