<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

$view = 'deliveries';

switch ($view) {
    default:
        $content = 'deliveries.php';
        $pageTitle = 'Hauling & Deliveries';
        $currentPage = 'Deliveries';
        break;
}

require_once '../include/root-layout.php';
