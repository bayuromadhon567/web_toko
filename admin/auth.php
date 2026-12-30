<?php
/**
 * BAYU CELL - Admin Authentication Guard
 */

require_once __DIR__ . '/../backend/db.php';

function checkAdminAuth(): void {
    if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['bayu_admin_id']) || empty($_SESSION['bayu_admin_logged'])) {
        header('Location: login.php');
        exit;
    }
}

function getCurrentAdmin(): ?array {
    if (empty($_SESSION['bayu_admin_id'])) {
        return null;
    }

    return [
        'id'       => $_SESSION['bayu_admin_id'],
        'username' => $_SESSION['bayu_admin_username'] ?? 'admin',
        'name'     => $_SESSION['bayu_admin_name'] ?? 'Admin BAYU CELL',
        'role'     => $_SESSION['bayu_admin_role'] ?? 'admin'
    ];
}
