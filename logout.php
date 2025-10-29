<?php
session_start();
require 'config1.php';
$_SESSION = [];
session_destroy();
header("Location: login1.php");
exit;  
?>