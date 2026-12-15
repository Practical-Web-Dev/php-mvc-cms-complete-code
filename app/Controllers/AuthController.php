<?php

require_once __DIR__ . '/../Models/UserModel.php';

function show_login($error_message = '') {

//Giving the browser tab a title
$page_title = "The Blog | Login";
//Show the login view
require __DIR__ . "/../Views/login.php";
}

//Submit the login
function submit_login() {
$login_error = 'Email or password is incorrect.';
 
//Make sure the form sent both fields
if (!isset($_POST['email'], $_POST['password'])) {
  show_login($login_error);
  return;
}

$email = $_POST['email'];
$password = $_POST['password'];

//Make sure both values are strings
if (!is_string($email) || !is_string($password)) {

show_login($login_error);
return;

}

if ($password === '' || strlen($password) > 72 || strpos($password, "\0") !== false) {

show_login($login_error);
return;

}

//Ask the model to find the account by email
$user = get_user_by_email(trim($email));

if ($user === null) {
  show_login($login_error);
  return;

}

//Check the typed password against the saved hash
$password_matches = password_verify($password, $user['password_hash']);

if ($password_matches === false) {
  show_login($login_error);
  return;
}

//Give the signed-in user a fresh session ID. Use session_id_changed to delete the old session ID
$session_id_changed = session_regenerate_id(true);

if (!$session_id_changed) {
  //Open the login form again and show a message
  show_login('Could not start your login session. Please try again...');
  return;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];
unset($_SESSION['delete_token']);

//Send the browser back to the login page so we can see if it remembers us.
header('Location: index.php?page=manage', true, 303);
exit;

}



function show_register($error_message = '') {

//Giving the browser tab a title
$page_title = "The Blog | Register";

//Show the login view
require __DIR__ . "/../Views/register.php";

}

function logout_user () {

//Remove the User ID that we saved in the session login
unset($_SESSION['user_id'], $_SESSION['user_email']);

//Send the browser back to the login page. The 303 will open it with a GET request
header('Location: index.php?page=login', true, 303);
exit;

}

function show_registration () {


//Make sure thr browser sent both fields
if (!isset($_POST['name'], $_POST['email'])) {

show_register('Please enter your name and email address!');
return;

}

//Read the values from the name and email inputs
$name = $_POST['name'];
$email = $_POST['email'];

//Check name input for empty and spaces
if (!is_string($name) || trim($name) === '') {
  show_register('Please enter your name');
  return;
}

//Ask PHP to verify the email adress
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
  show_register('Please enter a valid email address');
  return;
}

//Make sure both password fields match
if (!isset($_POST['password'], $_POST['confirm_password'])) {

  show_register('Please fill in both password fields!');
  return;

}

//Read the passwords that the user typed in
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if (!is_string($password) || $password === '' || $password !== $confirm_password) {

show_register('Please enter the same password in both fields');
return;

}


//Ask model to save the account
$account_created = create_user($name, $email, $password);

if ($account_created === false) {
  show_register('Account not created');
  return;
}

header('Location: index.php?page=login', true, 303);
exit;

}