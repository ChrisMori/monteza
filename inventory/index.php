<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

$view = 'inventory';

switch ($view) {
    default:
        $content = 'inventory.php';
        $pageTitle = 'Inventory';
        $currentPage = 'Inventory';
        break;
}

require_once '../include/root-layout.php';
