<?php
session_start();
session_destroy();

// Small delay for better UX
sleep(1);

header("Location: ../user_panel/index.php");
exit();
?>