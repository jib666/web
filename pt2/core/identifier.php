<?php

// Get the current script path (e.g. /users/a219191/pt2/index.php)
$scriptPath = $_SERVER['SCRIPT_NAME'];  

// Get only the file name from the script (e.g. index.php)
$fileName = basename($scriptPath);  

// Remove the file name from the script path (e.g. /users/a219191/pt2/)
$directoryPath = str_replace($fileName, "", $scriptPath);  

// Use only the path as the base URL, so it works on http or https and on any host
$baseUrl = $directoryPath;  

// Define it as a constant so you can use BASE_URL anywhere
define('BASE_URL', $baseUrl);

?>