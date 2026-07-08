<?php
session_start();

/* Remove all session variables */
session_unset();

/* Destroy session */
session_destroy();

/* Redirect to Login Page */
header("Location: ../authentication/login.php");
exit();
?>
