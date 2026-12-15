<?php

// Load the file that defines get_all_posts().
require_once __DIR__ . '/../Models/PostModel.php';


//Handle a request for the blog homepage
function show_home () {

$page_title = 'The Blog | Home';

// Ask the model for its posts.
$posts = get_all_posts();

//Show an error if the model couldn't load the posts
if ($posts === null) {
  http_response_code(500);
  echo 'Could not load the blog posts';
  return;
}

//Load home page in index.html
require __DIR__ . '/../Views/home.php';

}

