<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>
    <?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>
  </title>
</head>

<body>
  <!-- Header/Naviagation -->
  <header>
    <div class="container">
      <nav class="main-nav">
        <a href="index.php" class="logo-container">
          <span class="nav-logo">B</span>
          <span class="nave-logo-text">The Blog</span>
        </a>
        <ul class="nav-menu-links">
          <li class="nav-menu-li">
            <a href="index.php" class="nav-link">Blog</a>
          </li>
          <li class="nav-menu-li">
            <?php
            //Check whether the browser's session has a signed in user via the user ID
            $user_is_signed_in = isset($_SESSION['user_id']);

            if ($user_is_signed_in) {
            ?>

            <!-- Clicking Log Out sends the POST request to index.php -->
            <form action="index.php?page=logout" method="POST">
              <button type="submit" class="nav-login-link">Log Out</button>
            </form>
            <?php
            } else {
              ?>
            <a href="index.php?page=login" class="nav-login-link">Admin Login</a>
            <?php
            }
            ?>
          </li>
        </ul>
      </nav>

      <?php if ($user_is_signed_in) { ?>
      <p class="nav-account">
        <?php if (isset($_SESSION['user_email'])) { ?>
        Signed in as:
        <strong>
          <?php echo htmlspecialchars($_SESSION['user_email']);  ?>
        </strong>
        <?php } ?>
        <a href="index.php?page=manage" class="manage-posts-link">Manage Posts</a>
      </p>

      <?php } ?>

    </div>
  </header>
  <!-- Header/Naviagation End-->