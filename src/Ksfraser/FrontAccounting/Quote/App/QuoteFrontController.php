<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\App;

use ksfraser\FrontAccounting\Common\App\AbstractFrontController;

class QuoteFrontController extends AbstractFrontController
{
    public function __construct(
        QuoteAppShell $appShell,
        string $fallbackSecurityArea,
        string $path_to_root
    ) {
        parent::__construct($appShell, $fallbackSecurityArea, $path_to_root);
    }
}
