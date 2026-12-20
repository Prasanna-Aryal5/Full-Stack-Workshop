<?php
// logout.php - end the session and go back to the home page
require_once 'includes/auth.php';

$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;
