<?php
session_start();

//Connect DB File
require __DIR__ . "/app/Models/database.php";

// Load the file where we wrote db_connect().
require_once __DIR__ . '/app/Models/database.php';

//Load Home Controller
require_once __DIR__ . "/app/Controllers/HomeController.php";

//Load Post Controller
require_once __DIR__ . "/app/Controllers/PostController.php";

//Load Auth Controller
require_once __DIR__ . "/app/Controllers/AuthController.php";

//Load display file
require_once __DIR__ . "/app/views/display.php";

//Use the homepage when the user opens index.php by itself
$page = 'home';

//if the URL contains a page name, use that name
if (isset($_GET['page'])) {
  $page = $_GET['page'];
}

$request_method = $_SERVER['REQUEST_METHOD'];

if ($request_method === 'GET' && $page === 'home') {
//Run homepage function
show_home();
} else if ($request_method === 'GET' && $page === 'post') {

//Run home page function
show_post();

} else if ($request_method === 'GET' && $page === 'login') {

show_login();

} else if ($request_method === 'GET' && $page === 'register') 

{

show_register();

} else if ($request_method === 'POST' && $page === 'register') {

show_registration();

} else if ($request_method === 'POST' && $page === 'login') {

  submit_login();

}
 else if ($request_method === 'GET' && $page === 'manage') {

  require_once __DIR__ . '/app/Controllers/AdminController.php';
  show_manage_posts();

 } else if ($request_method === 'POST' && $page === 'logout') {

  logout_user();

 } else if ($request_method === 'GET' && $page === 'create') {
  require_once __DIR__ . '/app/Controllers/AdminController.php';
  show_create_post();

 } else if ($request_method === 'POST' && $page === 'create') {
    require_once __DIR__ . '/app/Controllers/AdminController.php';
    submit_create_post();


 } else if ($page === 'edit' && ($request_method === 'GET' || $request_method === 'POST')) {
 require_once __DIR__ . '/app/Controllers/AdminController.php';
 show_edit_post();

 } else if ($request_method === 'POST' && $page === 'delete') {
 require_once __DIR__ . '/app/Controllers/AdminController.php';
submit_delete_post();


 } else {
  http_response_code(404);

  $page_title = 'The Blog | Page not found';
  require __DIR__ . '/app/views/not-found.php';
}





?>