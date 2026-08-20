<?php
/**
 * SI KLIPPA — Logout
 */
require_once __DIR__ . '/../config/db.php';
clearAdminSession();
header('Location: /admin/login.php');
exit;

