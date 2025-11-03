<?php
session_start();
session_destroy();
header('Location: /pr/login.php');
exit();
?>



