<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\App;

use ksfraser\FrontAccounting\Common\App\AbstractAppShell;
use ksfraser\FrontAccounting\Common\Menu\FAModuleMenu;
use ksfraser\FrontAccounting\Quote\Controller\QuoteTabController;

class QuoteAppShell extends AbstractAppShell
{
    public function __construct()
    {
        parent::__construct('quote', 'index.php', 'view', 'quotes');

        $this->add_module(_("Quote"));

        $menu = new FAModuleMenu(
            'modules/ksf_FA_Quote/index.php',
            'view',
            ''
        );

        $menu->addItem('quotes', _("Quotes"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_QUOTE_VIEW');

        $this->add_extensions();
    }
}
