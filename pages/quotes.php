<?php
declare(strict_types=1);
use Ksfraser\FrontAccounting\Quote\Service\QuoteService;
$path_to_root = '../../..';
include_once($path_to_root . '/includes/session.inc');
add_access_extensions();
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) { display_error(_('Quote module dependencies are not installed')); exit; }
require_once $autoload;
$service = new QuoteService();
$action = isset($_GET['action']) ? (string) $_GET['action'] : 'list';
if ($action === 'list') {
    page(_('Quotes'));
    $quotes = $service->listAll();
    echo '<p>' . _('Quotes') . '</p>';
    echo '<table class="selection">';
    echo '<thead><tr>' . '<th>' . _('Quote Number') . '</th>' . '<th>' . _('Status') . '</th>' . '<th>' . _('Amount') . '</th>' . '<th>' . _('Valid Until') . '</th>' . '<th>' . _('Customer') . '</th>' . '<th>' . _('Actions') . '</th>' . '</tr></thead><tbody>';
    foreach ($quotes as $q) {
        echo '<tr>' . '<td>' . htmlspecialchars($q['label'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($q['fields']['quoteStatus'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($q['fields']['amount'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($q['fields']['validUntil'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($q['fields']['customer'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td><a href="' . htmlspecialchars($q['url'], ENT_QUOTES, 'UTF-8') . '" target="_blank">' . _('Edit') . '</a></td>' . '</tr>';
    }
    echo '</tbody></table>';
    end_page();
    exit;
}
display_error(_('Unknown action'));
exit;
