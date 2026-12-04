<?php
require_once "includes/bootstrap.php";
$auth->logout();
header("Location: login.php");
exit;
