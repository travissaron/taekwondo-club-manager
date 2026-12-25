<?php
/**
 * Judo Grading Syllabus Portal
 * Front controller: routes all requests through app/bootstrap.php & app/routes.php.
 * Requires PHP 8.1+ and PDO SQLite.
 */
declare(strict_types=1);

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "The Judo Grading Syllabus Portal requires PHP 8.1 or higher.\n";
    echo "Current host version: " . PHP_VERSION . "\n";
    exit;
}

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/routes.php';
