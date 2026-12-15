<?php

//The Model will call this function when it needs to access the database
function db_connect () {

//Connect MYSQL to this compuer
$host = "127.0.0.1";

//Save MYSQL Login Credentials
$username = "root";
$password = "root"; //'' XAMPP Password

//Choose the database we created for the app
$database = "mini_cms";

//Connect to database port
$port = 8889; //XAMPP 3306

//Open the connection to the database using our values above
$connection = mysqli_connect($host, $username, $password, $database, $port);

return $connection;

}