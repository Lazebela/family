<?php
require_once 'config/db.php';

// Destroy all sessions
session_destroy();

// Redirect to login page
redirect('login.php');
?>