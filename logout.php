<?php
session_start();
session_unset();
session_destroy();
setcookie("last_login", "", time() - 3600, "/"); // Optional: clear cookie on logout
header("Location: login.php");
exit;
?>