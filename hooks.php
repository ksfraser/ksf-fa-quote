<?php
declare(strict_types=1);

require_once __DIR__ . '/ComposerDependencies.php';
\ksfraser\FrontAccounting\Quote\Utils\ComposerDependencies::ensure(__DIR__);
$autoload_path = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload_path)) { require_once $autoload_path; }
require_once __DIR__ . '/includes/common.inc';
require_once __DIR__ . '/includes/events.inc';

use ksfraser\RelatedTo\DTO\RelatedRecordDto;

define('SS_ksf_FA_Quote', 158 << 8);
if (!defined('SA_QUOTE_VIEW')) {
    define('SA_QUOTE_VIEW', SS_ksf_FA_Quote | 1);
    define('SA_QUOTE_MANAGE', SS_ksf_FA_Quote | 2);
}

/**
 * Quote module hooks — owns the 'quote' type in RelatedTo, answers
 * RELATED_TO_FIELDS, QUOTE_RESOLVE and QUOTE_FIELDS.
 *
 * @package KsfFA_ksf_FA_Quote
 * @version 1.0.0
 * @BABOK Related: BR-QT-001
 */
class hooks_ksf_FA_Quote extends hooks {
    const RESPONDERS = array('RELATED_TO_FIELDS', 'QUOTE_RESOLVE', 'QUOTE_FIELDS');
    var $module_name = 'ksf_FA_Quote';
    var $version = '1.0.0';
    /**
     * @BABOK Related: BR-QT-001
     */
    function install_tabs($app) { }
    /**
     * @BABOK Related: BR-QT-001
     */
    function install_options($app) { }
    /**
     * @BABOK Related: BR-QT-001
     */
    function install_access() {
        $security_sections[SS_ksf_FA_Quote] = _("Quote Management");
        $security_areas['SA_QUOTE_VIEW'] = array(SA_QUOTE_VIEW, _("View quotes"));
        $security_areas['SA_QUOTE_MANAGE'] = array(SA_QUOTE_MANAGE, _("Manage quotes"));
        return array($security_areas, $security_sections);
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    function activate_extension($company, $check_only = true) {
        if ($check_only) { return true; }
        \ksfraser\FrontAccounting\Quote\Utils\ComposerDependencies::ensure(__DIR__);
        $this->update_databases($company, array('0_ksf_crm_quotes.sql' => array('ksf_crm_quotes')), false);
        return true;
    }
    private function ensure_composer_dependencies() {
        \ksfraser\FrontAccounting\Quote\Utils\ComposerDependencies::ensure(__DIR__);
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function getModuleConstants(&$data, $opts = null) {
        $data['constants'] = array('SS_ksf_FA_Quote' => SS_ksf_FA_Quote, 'SA_QUOTE_VIEW' => SA_QUOTE_VIEW, 'SA_QUOTE_MANAGE' => SA_QUOTE_MANAGE);
        return true;
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function getModuleCapabilities(&$data, $opts = null) {
        $data['capabilities'] = self::RESPONDERS;
        return true;
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function hasCapability(&$data, $opts = null) {
        $capability = is_array($opts) && isset($opts['capability']) ? $opts['capability'] : null;
        if ($capability === null && isset($data['capability'])) { $capability = $data['capability']; }
        $data['has_capability'] = in_array($capability, self::RESPONDERS, true);
        return $data['has_capability'];
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function respondToCapabilityRequest(&$data, $opts = null) {
        $request = is_array($opts) && isset($opts['request']) ? $opts['request'] : (isset($data['request']) ? $data['request'] : 'capabilities');
        $data['request'] = $request;
        $data['module'] = $this->module_name;
        if (strpos($request, 'has:') === 0) { return $this->hasCapability($data, array('capability' => substr($request, 4))); }
        switch ($request) {
            case 'capabilities': return $this->getModuleCapabilities($data, $opts);
            case 'constants': return $this->getModuleConstants($data, $opts);
            default: $data['error'] = 'Unknown request type: ' . $request; return null;
        }
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function RELATED_TO_FIELDS(&$data, $opts = null) {
        if (!isset($data['module']) || !is_string($data['module'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[module]'; return null; }
        if (!isset($data['type']) || !is_string($data['type'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[type]'; return null; }
        if ($data['type'] !== 'quote') { return null; }
        if (!isset($data['fields']) || !is_array($data['fields'])) { $data['fields'] = array(); }
        $data['fields'] = array_merge($data['fields'], array(
            'quoteNumber' => _('Quote Number'),
            'quoteStatus' => _('Quote Status'),
            'amount' => _('Amount'),
            'validUntil' => _('Valid Until'),
            'customer' => _('Customer'),
        ));
        return null;
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function QUOTE_RESOLVE(&$data, $opts = null) {
        if (!isset($data['quote_id']) || !is_numeric($data['quote_id'])) { $data['error'] = 'QUOTE_RESOLVE requires data[quote_id]'; return null; }
        if (!isset($data['dto']) || !$data['dto'] instanceof RelatedRecordDto) { $data['error'] = 'QUOTE_RESOLVE requires data[dto] as RelatedRecordDto'; return null; }
        $service = new \Ksfraser\FrontAccounting\Quote\Service\QuoteService();
        $data['result'] = $service->resolveById((int) $data['quote_id'], $data['dto']);
        return null;
    }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function QUOTE_FIELDS(&$data, $opts = null) {
        $data['fields'] = array(
            'quoteNumber' => _('Quote Number'),
            'quoteStatus' => _('Quote Status'),
            'amount' => _('Amount'),
            'validUntil' => _('Valid Until'),
            'customer' => _('Customer'),
        );
        return null;
    }
}
