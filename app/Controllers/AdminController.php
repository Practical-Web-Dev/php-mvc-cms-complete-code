<?php

function show_manage_posts() {
  //Check if a user is signed in
  $user_is_signed_in = isset($_SESSION['user_id']);

  if (!$user_is_signed_in) {
    //Send the browser back to the login page
    header('Location: index.php?page=login');
    exit;
  }

  $page_title = 'The Blog | Manage Posts';

  //Load the file that contains our get_posts_by_user() function
  require_once __DIR__ . '/../Models/PostModel.php';

  //Get the signed in user ID from the session as a whole number
  $user_id = (int) $_SESSION['user_id'];
  //Ask the model for the users posts using $posts
  $posts = get_posts_by_user($user_id);

  //Give the delete forms a token from this session
  if (!isset($_SESSION['delete_token'])) {
    $_SESSION['delete_token'] = bin2hex(random_bytes(32));
  }

  $delete_token = $_SESSION['delete_token'];

  //Show the manage posts dashbaord
  require __DIR__ . '/../Views/manage-posts.php';
}

function submit_delete_post () {

//Make sure the author is signed in for the delete request
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php?page=login', true, 303);
  exit;
}

//Check that the submitted token matches the one saved in the session
$sent_token = filter_input(INPUT_POST, 'delete_token');

if (!isset($_SESSION['delete_token']) || !is_string($sent_token) || !hash_equals($_SESSION['delete_token'], $sent_token)) {

http_response_code(403);
echo 'Could not verify the delete request. Return to Manage Posts and try again';
return;

}

//Read the post ID from the hidden field in the form
$post_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!is_int($post_id) || $post_id < 1) {

http_response_code(400);
echo 'Invalid post ID.';
return;

}

//Ask the model to delete this post for the signed in writer
require_once __DIR__ . '/../Models/PostModel.php';
$user_id = (int) $_SESSION['user_id'];
$deleted_rows = delete_post_for_user($post_id, $user_id);


//Do this iof no post is found in MYSQL
if ($deleted_rows === 0) {
  http_response_code(404);
  $page_title = 'The Blog | Post Not Found';
  require __DIR__ . '/../Views/not-found.php';
  return;
}

//One deleted row means it worked
if ($deleted_rows === 1) {
  header('Location: index.php?page=manage', true, 303);
  exit;
}

http_response_code(500);
echo 'Could not delete this post. Please try again';

}

function show_create_post ($error_message = '', $title = '', $content = '') {
  //check for the user ID we saved in the session at login
  $user_is_signed_in = isset($_SESSION['user_id']);

  //If the writer is signed out, send them to the login page
  if (!$user_is_signed_in) {
    header('Location: index.php?page=login');
    exit;
  }

  //Set the browser tab title
  $page_title = 'The Blog | Create Post';
  //Open the create post view
  require __DIR__ . '/../Views/create-post.php';
}

function submit_create_post () {

//Check of the session has a logged in user
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login', true, 303);
    exit;
}

//Make sure the browser sends both fields
if (!isset($_POST['title'], $_POST['content'])) {
  show_create_post('Pleaswe enter a title and some content!');
  return;
}

//Read the values from the form
$title = $_POST['title'];
$content = $_POST['content'];

//Make sure both vaules are text
if (!is_string($title) || !is_string($content)) {
    show_create_post('Title and content must be plain text...');
  return;
}

//Remove whitespace at the start and end of the title and content
$title = trim($title);
$content = trim($content);

//After trim, a title made of spaces will count as an empty string
if ($title === '') {
  show_create_post('Please enter a valid post title', $title, $content);
  return;
}

//Count the chracters so the title fit inside our database column
if (mb_strlen($title. 'UTF-8') > 200) {
   show_create_post('Please keep the title to 200 characters or fewer', $title, $content);
  return;
}

//Ask for content if the wrtiter left it blank
if ($content === '') {
  show_create_post('Please enter some post content', $title, $content);
  return;
}

//Make sure the content does not excede 65,535 bytes
if (strlen($content) > 65535) {
  show_create_post('Your post content is too long', $title, $content);
  return;
}

//Load create_post() from the Model
require_once __DIR__ . '/../Models/PostModel.php';

//Get the signed in writers ID so the new post belongs to them
$user_id = (int) $_SESSION['user_id'];

//Ask the model to save the validated title and content
$post_saved = create_post($user_id, $title, $content);

//If saving the post failed reopen the post with an error message
if ($post_saved === false) {
  show_create_post('Could not save the post. Please try again', $title, $content);
  return;
}

//If post is saved, send the user back to the manage posts dashboard
header('Location: index.php?page=manage', true, 303);
exit;

}

function show_edit_post () {
  //Send signed out visitor tp login
  if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
  }

  //Read the ID from the URL. Start with no post loaded.
  $post_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
  $post = null;

  //Look up the post if the URL gave us a positive whole number.
  if (is_int($post_id) && $post_id > 0) {
    require_once __DIR__ . '/../Models/PostModel.php';
    $user_id = (int) $_SESSION['user_id'];
    $post = get_post_for_user($post_id, $user_id);
  }

  if ($post === false) {
    http_response_code(500);
    echo "Could not load this post";
    return;
  }

//Use null if no post van be editied by that writer at that address
if ($post === null) {
  http_response_code(404);
  $page_title = 'The Blog | Post Not Found';
  require __DIR__ . '/../Views/not-found.php';
  return;
}

$error_message = '';

//Run when writer clicks "save changes"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//Make sure both fields arrived as text
if (!isset($_POST['title'], $_POST['content']) || !is_string($_POST['title']) ||!is_string($_POST['content']) ) {
$error_message = 'Please enter a title and some content';
} else {
  //Put the submitted text in $post so the form can show it again if the database can't save it or if form validation fails.
  $post['title'] = trim($_POST['title']);
  $post['content'] = trim($_POST['content']);

//Use the same validation rules as create post
if ($post['title'] === '') {
  $error_message = 'Please enter a post title';
} else if (mb_strlen($post['title'], 'UTF-8') > 200) {
  $error_message = 'Keep the title to 200 chracters or fewer';
} else if  ($post['content'] === '') {
  $error_message = 'Please enter some post content';
} else if (strlen($post['content']) > 65535){
    $error_message = 'Your post content is too long';
}

}

//Save after both fields pass validation
if ($error_message === '') {
  $post_saved = update_post_for_user($post_id, $user_id, $post['title'], $post['content']);

if ($post_saved) {
  header('Location: index.php?page=manage', true, 303);
  exit;

}

$error_message = 'Could not save your changes. Please try again.';
}

}

//Open the form with the saved post available as $post;
$page_title = 'The Blog | Edit Post';
require __DIR__ . '/../Views/edit-post.php';

}