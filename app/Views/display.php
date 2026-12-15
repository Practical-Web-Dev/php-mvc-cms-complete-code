<?php

//Get the first line of a post for each post card.
function post_preview($content) {

//1. Take off extra spaces and blank lines at the end.
$content = trim($content);

//2. Split the post into line. \n means a new line
$lines = explode("\n", $content);

//3. Pick the first line. Its spot in the list is 0
$first_line = $lines[0];

//4. Take off extra space around that line and give it back
return trim($first_line);

}