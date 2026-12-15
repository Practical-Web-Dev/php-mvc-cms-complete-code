<?php

//Display the shared header before homepage content
require __DIR__ . '/header.php';

?>

<main>
    <!-- Showcase -->
    <section class="showcase">
      <div class="container">
        <div class="showcase-text-container">
          <p class="showcase-label">THE BLOG</p>
          <h1 class="showcase-heading">Ideas worth sharing.</h1>
          <p class="showcase-p">Notes on learning, building, and creating for the web.</p>
        </div>
      </div>
    </section>
    <!-- Showcase End -->

    <!-- Blog Posts -->
    <section class="blog-posts">
      <div class="container">
        <h2 class="blog-posts-heading">Latest posts</h2>
        <?php
        //Show the featured card when we have at least one post
        if (count($posts) > 0) {
          //The model will put the newest post 1st on the list
          $featured_post = $posts[0];

          //Get the first line of the featured post
          $featured_preview = post_preview($featured_post['content']);
       ?>
        <div class="featured-post-container">
          <p class="post-date">
          <?php

          //Read the date saved on the featured post
          $timestamp = strtotime($featured_post['created_at']);
         
          echo date('F j, Y', $timestamp)
          ?>
          </p>
          <h3 class="featured-post-heading"><?php echo htmlspecialchars($featured_post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p class="post-p"><?php echo htmlspecialchars($featured_preview, ENT_QUOTES, 'UTF-8'); ?></p>
          <a class="post-link" href="index.php?page=post&amp;id=<?php echo $featured_post['id']; ?>">Read post &rarr;</a>
        </div>
         <?php 
         } else {
          //If the post list is empty, show the user a no posts message
          echo '<p>No posts have been created yet...</p>';
         }
         ?>
        <div class="blog-posts-grid-container">
          <?php
          //Look at one post at a time and remember it's spot in the list
          foreach ($posts as $position => $post) {
            //Make the post a small card if it comes after 0
            if ($position > 0) {
            
            //Get the first line of the post we are looking at now
            $card_preview = post_preview($post['content']);

            ?>
          <div class="post-card">
            <p class="post-date">
              <?php 
            //Read the date saved on the featured post
            $timestamp = strtotime($post['created_at']);
            echo date('F j, Y', $timestamp)         
            ?>
            </p>
            <h3 class="post-heading"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="post-p"><?php echo htmlspecialchars($card_preview, ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="post-link" href="index.php?page=post&amp;id=<?php echo $post['id']; ?>">Read post &rarr;</a>
          </div>
          <?php
            } //Ends the check for the small card
          }// This ends the loop after php has looked at every post
          ?>
        </div>
      </div>
    </section>
    <!-- Blog Posts End -->
  </main>

  <?php

//Display the shared header before homepage content
require __DIR__ . '/footer.php';

?>