<?php
// filepath: /c:/Users/DELL/Desktop/30k/logout.php

// Start the session
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to the login page
header("Location: login.php");
exit();
?>