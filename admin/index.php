<?php
require_once '../includes/config.php';
if (isAdmin()) {
    redirect(ADMIN_PATH . 'dashboard.php');
} else {
    redirect(ADMIN_PATH . 'login.php');
}
