<?php
session_start();
session_destroy();
header("Location: ../user_panel/index.php");
exit();
?>