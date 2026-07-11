<?php
define('FCPATH', __DIR__ . '/public/');
define('ENVIRONMENT', 'development');
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/bootstrap.php'; // Wait, bootstrap in CI4.5+ is different, but let me try a simple script that mocks the class.
