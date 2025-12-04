<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('config/config.php');

// including the classes
require_once 'database/connection.php';
require_once 'classes/Object.php';
require_once 'classes/User.php';

//include the function
require_once 'functions.php';



// makeing global objects
global $pdo;
session_start();
$obj = new Objects($pdo);
$Ouser = new User($pdo);









?>
