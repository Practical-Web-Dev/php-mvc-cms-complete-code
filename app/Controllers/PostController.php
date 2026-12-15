<?php

//Open the page that show the blog post
function show_post() {
//Give the browser tab a page title
$page_title = "The Blog | Post";

//Check if the URl has an ID
if (isset($_GET['id'])) {
//Read the id as whole number and save it in the $post_id.
$post_id = (int) $_GET['id'];

//Load the file where we wrote get_post_by_id()
require_once __DIR__ . '/../Models/PostModel.php';

//Find the post with the id from the link
$post = get_post_by_id($post_id);

//If we found the post, show its title in the browser tab
if ($post !== null) {

$page_title = "The Blog | " . $post['title'];

}

}

//If we have no post to show, open the page not found view
if (!isset($post)) {
  //Tell the browser that the requested post was not found
  http_response_code(404);

//Set the tab title and show our missing page screen (view)
$page_title = "The Blog | Page not found...";
require __DIR__ . '/../Views/not-found.php';

//End show_post(Here)
return;


}

//Show the arciticle view (frontend)
require __DIR__ . '/../Views/post.php';
}


?>