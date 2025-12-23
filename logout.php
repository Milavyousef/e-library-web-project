<?php
require_once __DIR__ . '/../includes/auth.php';
session_destroy();
header("Location: /e_library/public/index.php");
exit;
