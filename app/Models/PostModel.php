<?php

// Give the homepage two sample posts.
function get_all_posts() {

//Load the database
require_once __DIR__ . '/database.php';
mysqli_report(MYSQLI_REPORT_OFF);
$connection = db_connect();

if ($connection === false) {
    return null;
}

//Ask for the same four fields our sample posts had. Put the newest post first. If 2 dates match, user the higher ID first.
$sql = 'SELECT id, title, content, created_at FROM posts
        ORDER BY created_at DESC, id DESC';


//Run the query and check whether MYSQL could answer it
$result = mysqli_query($connection, $sql);

if ($result === false) {
    return null;
}

//Start an empty list and read the first row
$posts = [];
$post = mysqli_fetch_assoc($result);

//Make each row an array with column names and keys
while (is_array($post)) {
    //Keep the ID as a whole number for the article lookup.
    $post['id'] = (int) $post['id'];

    //Add this row to the list, then read the next one
    $posts[] = $post;
    $post = mysqli_fetch_assoc($result);
}

//Check if the rows can be read. 
if ($post === false) {
    return null;
}

//Give the controller the full list, even if there are zero posts. 
return $posts;

}

function get_post_by_id($post_id) {

//Get the list of posts we already made
$posts = get_all_posts();

//Stop if the model can't load the list.
if ($posts === null) {
    return null;
}

//Send back the post whose ID matches the requested ID
foreach ($posts as $post) {
    //check if this post has the ID we ask for
    if ($post['id'] === $post_id) {
        //post found, give us the whole post
        return $post;
    }
}

//We reached the end of the list without finding that ID
return null;

}

function get_posts_by_user ($user_id) {

//Load the file that defines db_connect
require_once __DIR__ . '/database.php';

//Connect to MySQL. Return null if the connection fails
mysqli_report(MYSQLI_REPORT_OFF);
$connection = db_connect();

if ($connection === false) {
    return null;
}

//Select the writer's posts and put the newest post first
$sql = 'SELECT title, id, created_at FROM posts 
        WHERE user_id = ?
        ORDER BY created_at DESC, id DESC'; 

$statement = mysqli_prepare($connection, $sql);

if ($statement === false) {
    return null;
}

//Give MYSQL the writers ID. The i stands for integer
$user_id_added = mysqli_stmt_bind_param($statement, 'i', $user_id);

if ($user_id_added === false) {
    return null;
}

//Run the query
$query_ran = mysqli_stmt_execute($statement);

if ($query_ran === false) {
    return null;
}


//Give PHP 2 variables to fill in when it reads a row
$id = 0;
$title = '';
$created_at = '';
$columns_connected = mysqli_stmt_bind_result($statement, $title, $id, $created_at);

if ($columns_connected === false) {
    return null;
}

//Start with an empty list and try to read the first row.
$posts = [];
$row_found = mysqli_stmt_fetch($statement);

//Add one post to the list each time PHP reads a row
while ($row_found === true) {
    $posts[] = [
        'id' => (int) $id,
        'title' => $title,
        'created_at' => $created_at
    ];

    //Read the next row before the loop checks again
    $row_found = mysqli_stmt_fetch($statement);

    //Return null if reading a row failed
    if ($row_found === false) {
        return null;
    }
}


    //Give the controller the list, even if it's empty
    return $posts;

}

function get_post_for_user($post_id, $user_id) {

require_once __DIR__ . '/database.php';

//Connect to MySQL. Return null if the connection fails
mysqli_report(MYSQLI_REPORT_OFF);
$connection = db_connect();

if ($connection === false) {
    return null;
}

//Check the post ID and the ID of the writer who owns it.
$sql = 'SELECT title, content FROM posts WHERE id = ? AND user_id = ?';
$statement = mysqli_prepare($connection, $sql);

if ($statement === false) {
    return false;
}

$ids_added = mysqli_stmt_bind_param($statement, 'ii', $post_id, $user_id);

if ($ids_added === false) {
    return false;
}

$query_ran = mysqli_stmt_execute($statement);

if ($query_ran === false) {
    return false;
}

//Read the saved content and title into these variables
$title = '';
$content = '';
$columns_connected = mysqli_stmt_bind_result($statement, $title, $content);

if ($columns_connected === false) {
    return false;
}

$row_found = mysqli_stmt_fetch($statement);

if ($row_found === false) {
    return false;
}

if ($row_found === null) {
    return null;
}

//Give the edit form and the post ID and the saved text
return [
    'id' => $post_id, 
    'title' => $title, 
    'content' => $content
];

}

function create_post($user_id, $title, $content) {
    //Load the file that connects to the database
    require_once __DIR__ . '/database.php';

    //Connect to MySQL. Return null if the connection fails
    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = db_connect();

    if ($connection === false) {
    return null;
    }

    //Prepare sql and leave a ? for each value that is to be saved
    $sql = 'INSERT INTO posts (user_id, title, content) VALUES (?,?,?)';
    $statement = mysqli_prepare($connection, $sql);

    if($statement === false) {
        return false;
    }

    //Give MYSQL the three values in order. iss means one integer followed by 2 strings
    $values_added = mysqli_stmt_bind_param($statement, 'iss', $user_id, $title, $content);

    if ($values_added === false) {
        return false;
    }

    //Run the INSERT and tell the Controller whether it worked. 
    $post_saved = mysqli_stmt_execute($statement);
    return $post_saved;
}

function update_post_for_user($post_id, $user_id, $title, $content) {

 //Load the file that connects to the database
    require_once __DIR__ . '/database.php';

    //Connect to MySQL. Return null if the connection fails
    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = db_connect();

    if ($connection === false) {
    return null;
    }

    //Change the title and content only for the post the writer owns
    $sql = 'UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?';
    $statement = mysqli_prepare($connection, $sql);
    
    if ($statement === false) {
        return false;
    }

    $values_added = mysqli_stmt_bind_param($statement, 'ssii', $title, $content, $post_id, $user_id);

    if ($values_added === false) {
        return false;
    }

    //Run the update
    $query_ran = mysqli_stmt_execute($statement);

    if ($query_ran === false) {
        return false;
    }

    //If MYSQL changed a row, the save worked
    if (mysqli_stmt_affected_rows($statement) > 0) {
        return true;
    }

    //A save with identical text can change zero rows. 
    $post = get_post_for_user($post_id, $user_id);
    return is_array($post);

}

function delete_post_for_user ($post_id, $user_id) {
    //Load the file that connects to the database
    require_once __DIR__ . '/database.php';

    //Connect to MySQL. Return null if the connection fails
    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = db_connect();

    if ($connection === false) {
    return null;
    }

    //Match the post and writer who owns it
    $sql = 'DELETE FROM posts WHERE id = ? AND user_id = ?';
    $statement = mysqli_prepare($connection, $sql);

    if ($statement === false) {
        return false;
    }

    $ids_added = mysqli_stmt_bind_param($statement, 'ii', $post_id, $user_id);

    if ($ids_added === false) {
        return false;
    }

    $query_ran = mysqli_stmt_execute($statement);

    if ($query_ran === false) {
        return false;
    }

    //Give the controller the number of rows MYSQL deleted
    return mysqli_stmt_affected_rows($statement);
}