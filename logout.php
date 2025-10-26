<?php
session_start();
session_unset();
session_destroy();
header("Location: http://localhost/shoes_ordering_system/index.php");
exit();
?>