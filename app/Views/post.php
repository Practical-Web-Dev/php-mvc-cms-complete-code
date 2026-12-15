<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

  <main>
    <!-- Single Post -->
    <article class="single-post">
      <div class="container">
        <a href="index.php" class="post-link">&larr; Back to blog</a>
        <div class="single-post-heading-container">
          <p class="post-date">
          <?php
          //Check if the post has a saved date
           if (isset($post['created_at'])) {
           //Turn the raw date into a number that PHP can format
           $timestamp = strtotime($post['created_at']);

           //show formatted month, day, year
           echo date('F j, Y', $timestamp);
          } 
          ?>
          </p>
          <h1 class="single-post-heading">
          <?php
          //Check if the controller gave us a post with a title
          if (isset($post['title'])) {
            //Show that title as the h1 heading
            echo $post['title'];
          } else {
            //Use a generic placeholder heading
            echo 'Blog Post';
          }
          ?>
          </h1>
        </div>
        <div class="single-post-text-container">
          <p class="single-post-p">
          <?php
          if (isset($post['content'])) {
            //keep any HTML written by the user as text
            $article_text = htmlspecialchars($post['content']);

            //Show the full text with any linebreaks
            echo nl2br($article_text);
          }
          ?>
          </p>
        </div>
        <a href="index.php" class="post-link">&larr; Back to blog</a>
      </div>
    </article>
    <!-- Single Post End -->
  </main>

    <?php

//Display the shared header before homepage content
require __DIR__ . '/footer.php';

?>