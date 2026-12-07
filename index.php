<?php
require_once 'general-library/database.php';
require_once 'general-library/auth.php';
require_once 'include/config.php';

checkUser();

$currentPage = 'Dashboard';
$content = 'dashboard/dashboard.php';
$pageTitle = 'Monteza';

require_once 'include/root-layout.php';
