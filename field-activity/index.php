<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

$view = 'field';

switch ($view) {
    default:
        $content = 'field.php';
        $pageTitle = 'Field Activity';
        $currentPage = 'Field Activity';
        break;
}

require_once '../include/root-layout.php';
