<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

if (isset($_GET['field'])) {
    $view = 'field';
} else if (isset($_GET['map'])) {
    $view = 'map';
} else {
    $view = 'farm';
}

switch ($view) {
    case 'field':
        $content = 'field.php';
        $pageTitle = 'Field';
        $currentPage = 'Field';
        break;

    case 'map':
        $content = 'map.php';
        $pageTitle = 'Map';
        $currentPage = 'Map';
        break;

    default:
        $content = 'farm.php';
        $pageTitle = 'Farm';
        $currentPage = 'Farm';
        break;
}

require_once '../include/root-layout.php';
