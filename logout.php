<?php
// logout.php - Step 5: Ends user session for EduMate

session_start();
session_destroy();
header("Location: login.php");
exit();
?>
