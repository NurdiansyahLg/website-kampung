<?php
require_once '../config.php';
requireLogin();

// Logout functionality
session_destroy();
redirect('../index.php');
?>