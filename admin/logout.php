<?php
/**
 * BAYU CELL - Admin Logout
 */

require_once __DIR__ . '/../backend/config.php';

clearAdminAuthSession();

header('Location: login.php?logout=1');
exit;
