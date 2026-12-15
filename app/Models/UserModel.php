<?php
function create_user ($name, $email, $password) {

//Make sure bcrypt can read the user password
if (strlen($password) > 72 || strpos($password, "\0") !== false) {
  return false;
}

$password_hash = password_hash($password, PASSWORD_BCRYPT);

//Connect to MYSQL. Stop if the connection fails
mysqli_report(MYSQLI_REPORT_OFF);
$connection = db_connect();

if ($connection === false) {
  return false;
}

//Get INSERT Ready. Each Question mark is a spot for a value
$sql = 'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)';
$statement = mysqli_prepare($connection, $sql);

if ($statement === false) {

return false;

}

//Give the INSERT its three values in order. Each s means string
$values_added = mysqli_stmt_bind_param($statement, 'sss', $name, $email, $password_hash);

if($values_added === false) {
  return false;
}

//Run the insert and tell the controller wheter it worked
$account_saved = mysqli_stmt_execute($statement);
return $account_saved;

}

function get_user_by_email ($email) {

//Connect to MYSQL
mysqli_connect(MYSQLI_REPORT_OFF);
$connection = db_connect();

if ($connection === false) {
return null;
}

//Get SELECT Query Ready. ? is for the email
$sql = 'SELECT id, email, password_hash FROM users WHERE email = ?';
$statement = mysqli_prepare($connection, $sql);

if ($statement === false) {
  return null;
}

//Give the SELECT the email and run it;
$email_added = mysqli_stmt_bind_param($statement, 's', $email);

if ($email_added === false) {
  return null;
}

$query_ran = mysqli_stmt_execute($statement);

if ($query_ran === false) {
  return null;
}

//Make 2 variables for the columns we asked for
$user_id = 0;
$saved_email = '';
$password_hash = '';

$columns_connected = mysqli_stmt_bind_result($statement, $user_id, $saved_email, $password_hash);

if ($columns_connected === false) {
  return null;
}

//read the row. If there is one with the email entered, Have PHP fill both variables
$row_found = mysqli_stmt_fetch($statement);

if ($row_found !== true) {
  return null;
}

return [
  'id' => $user_id,
  'email' => $saved_email,
  'password_hash' => $password_hash
];

}