<?php
/**
 * BAYU CELL - Admin Authentication Guard
 * Mendukung session PHP (XAMPP) dan signed cookie stateless (Vercel Serverless).
 */

require_once __DIR__ . '/../backend/db.php';

function checkAdminAuth(): void {
    if (getAuthenticatedAdmin() === null) {
        header('Location: login.php');
        exit;
    }
}

function getCurrentAdmin(): ?array {
    return getAuthenticatedAdmin();
}
