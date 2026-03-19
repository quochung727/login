<?php
session_start();

// Hủy bỏ tất cả các biến session
$_SESSION = array();

// Hủy bỏ session
session_destroy();

// Chuyển hướng người dùng về trang đăng nhập
header("Location: login.php");
exit;
?>