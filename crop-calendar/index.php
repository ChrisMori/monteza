<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

$view = 'crop';

switch ($view) {
    default:
        $content = 'crop.php';
        $pageTitle = 'Crop Calendar';
        $currentPage = 'Crop Calendar';
        break;
}

require_once '../include/root-layout.php';
