<?php
declare(strict_types=1);

use Ksfraser\FrontAccounting\Quote\App\QuoteFrontController;
use Ksfraser\FrontAccounting\Quote\App\QuoteAppShell;

$path_to_root = '../..';

if (file_exists(__DIR__ . '/bootstrap.php')) {
    require_once __DIR__ . '/bootstrap.php';
}

$frontController = new QuoteFrontController(
    new QuoteAppShell(),
    'SA_QUOTE_VIEW',
    $path_to_root
);

$page_security = $frontController->getSecurityArea();
include_once($path_to_root . "/includes/session.inc");
add_access_extensions();

include_once($path_to_root . "/includes/ui.inc");

$frontController->run();
