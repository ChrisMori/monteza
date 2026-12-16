<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

$view = 'production';

switch ($view) {
    default:
        $content = 'production.php';
        $pageTitle = 'Harvest & Production';
        $currentPage = 'Production';
        break;
}

require_once '../include/root-layout.php';
