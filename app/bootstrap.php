<?php
declare(strict_types=1);

define('ROOT_DIR', dirname(__DIR__));
define('APP_DIR', __DIR__);
define('PUBLIC_DIR', ROOT_DIR . '/public');
define('DATA_DIR', ROOT_DIR . '/data');

require_once APP_DIR . '/helpers.php';
require_once APP_DIR . '/data/site.php';
require_once APP_DIR . '/data/features.php';
require_once APP_DIR . '/data/security.php';
require_once APP_DIR . '/data/wallets.php';
require_once APP_DIR . '/data/compare.php';
require_once APP_DIR . '/data/docs_a.php';
require_once APP_DIR . '/data/docs_b.php';
require_once APP_DIR . '/data/learn_a.php';
require_once APP_DIR . '/data/learn_b.php';
require_once APP_DIR . '/data/guides.php';
require_once APP_DIR . '/data/support.php';
require_once APP_DIR . '/data/legal.php';
require_once APP_DIR . '/data/faq.php';
require_once APP_DIR . '/data/company.php';
require_once APP_DIR . '/pages_core.php';
require_once APP_DIR . '/pages_core_b.php';
require_once APP_DIR . '/pages_content.php';
require_once APP_DIR . '/pages_content_b.php';
require_once APP_DIR . '/routes.php';
