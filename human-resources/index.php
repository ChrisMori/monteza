<?php
require_once '../general-library/database.php';
require_once '../general-library/auth.php';
require_once '../include/config.php';

checkUser();

if (isset($_GET['attendance'])) {
    $view = 'attendance';
} else if (isset($_GET['payroll'])) {
    $view = 'payroll';
} else {
    $view = 'employee';
}

switch ($view) {
    case 'attendance':
        $content = 'attendance.php';
        $pageTitle = 'Attendance';
        $currentPage = 'Attendance';
        break;

    case 'payroll':
        $content = 'payroll.php';
        $pageTitle = 'Payroll';
        $currentPage = 'Payroll';
        break;

    default:
        $content = 'employee.php';
        $pageTitle = 'Employee';
        $currentPage = 'Employee';
        break;
}

require_once '../include/root-layout.php';
