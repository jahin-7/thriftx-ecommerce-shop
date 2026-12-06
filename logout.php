<?php
require_once __DIR__ . '/includes/csrf.php';
session_destroy();
header('Location: index.php');
exit();
?>
