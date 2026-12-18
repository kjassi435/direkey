<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
dispatch($_SERVER['REQUEST_URI'] ?? '/');
