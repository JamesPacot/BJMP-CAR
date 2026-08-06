<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function require_login()
{
    if (!current_user()) {
        redirect_to('index.php');
    }
}

function require_admin()
{
    if (!current_user()) {
        redirect_to('../index.php');
    }
    if (current_user()['role'] !== 'admin') {
        redirect_to('../dashboard.php');
    }
}

function require_applicant()
{
    require_login();
    if (current_user()['role'] !== 'applicant') {
        redirect_to('admin/dashboard.php');
    }
}
