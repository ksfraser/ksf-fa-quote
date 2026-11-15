<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\Tests\Unit;

use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../hooks.php';

/**
 * Tests for \hooks_ksf_FA_Quote responders (RELATED_TO_FIELDS, QUOTE_RESOLVE,
 * QUOTE_FIELDS).
 *
 * @package Ksfraser\FrontAccounting\Quote\Tests\Unit
 * @since   1.0.0
 */
class QuoteHooksTest extends TestCase
{
    /** @var \hooks_ksf_FA_Quote */
    private $hooks;

    protected function setUp(): void
    {
        $this->hooks = new \hooks_ksf_FA_Quote();
        $GLOBALS['KSF_HOOK_HANDLER'] = null;
        $GLOBALS['KSF_DB_RESULT']   = false;
        $GLOBALS['KSF_DB_ROWS']     = array();
    }

    private function data(array $overrides = array()): array
    {
        return array_merge(array(
            'module' => 'ksf_FA_Lead',
            'type'   => 'quote',
            'fields' => array(),
        ), $overrides);
    }

    public function testRespondersDeclared(): void
    {
        $this->assertContains('RELATED_TO_FIELDS', \hooks_ksf_FA_Quote::RESPONDERS);
        $this->assertContains('QUOTE_RESOLVE', \hooks_ksf_FA_Quote::RESPONDERS);
        $this->assertContains('QUOTE_FIELDS', \hooks_ksf_FA_Quote::RESPONDERS);
    }

    public function testRelatedToFieldsSetsQuoteFields(): void
    {
        $data = $this->data(array('type' => 'quote'));
        $this->hooks->RELATED_TO_FIELDS($data);

        $this->assertSame(array(
            'quoteNumber' => 'Quote Number',
            'quoteStatus' => 'Quote Status',
            'amount'      => 'Amount',
            'validUntil'  => 'Valid Until',
            'customer'    => 'Customer',
        ), $data['fields']);
    }

    public function testRelatedToFieldsIgnoresNonQuoteType(): void
    {
        $data = $this->data(array('type' => 'lead'));
        $this->hooks->RELATED_TO_FIELDS($data);

        $this->assertSame(array(), $data['fields']);
    }

    public function testQuoteFieldsReturnsFieldMap(): void
    {
        $data = array();
        $this->hooks->QUOTE_FIELDS($data);

        $this->assertSame(array(
            'quoteNumber' => 'Quote Number',
            'quoteStatus' => 'Quote Status',
            'amount'      => 'Amount',
            'validUntil'  => 'Valid Until',
            'customer'    => 'Customer',
        ), $data['fields']);
    }

    public function testQuoteResolveNotFoundSetsResult(): void
    {
        $dto = new RelatedRecordDto('quote', '3', 'quote', '3', null);
        $data = array('quote_id' => 3, 'dto' => $dto);

        $this->hooks->QUOTE_RESOLVE($data);

        $this->assertArrayHasKey('result', $data);
        $result = $data['result'];
        $this->assertIsArray($result);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('quote', $result['dto']->lhsType);
        $this->assertSame('0', $result['dto']->lhsId);
        $this->assertSame('#', $result['url']);
        $this->assertSame('Quote #3', $result['label']);
        $this->assertSame(array(
            'quoteNumber' => 'Quote Number',
            'quoteStatus' => 'Quote Status',
            'amount'      => 'Amount',
            'validUntil'  => 'Valid Until',
            'customer'    => 'Customer',
        ), $result['fields']);
    }

    public function testQuoteResolveFoundSetsPopulatedResult(): void
    {
        $GLOBALS['KSF_DB_RESULT'] = true;
        $GLOBALS['KSF_DB_ROWS']   = array(array(
            'id'            => 8,
            'quote_number'  => 'Q-88',
            'quote_status'  => 'sent',
            'amount'        => '1250',
            'valid_until'   => '2026-03-31',
            'customer_id'   => 'C100',
            'contact_id'    => 'P5',
            'description'   => 'Widgets',
            'created_at'    => '',
        ));

        $dto = new RelatedRecordDto('quote', '8', 'quote', '8', null);
        $data = array('quote_id' => 8, 'dto' => $dto);

        $this->hooks->QUOTE_RESOLVE($data);

        $result = $data['result'];
        $this->assertSame('8', $result['dto']->lhsId);
        $this->assertSame('Q-88', $result['fields']['quoteNumber']);
        $this->assertSame('sent', $result['fields']['quoteStatus']);
        $this->assertSame('1250', $result['fields']['amount']);
        $this->assertSame('2026-03-31', $result['fields']['validUntil']);
        $this->assertSame('C100', $result['fields']['customer']);
        $this->assertStringContainsString('quote_id=8', $result['url']);
    }

    public function testQuoteResolveRequiresQuoteIdAndDto(): void
    {
        $data = array('dto' => new RelatedRecordDto('quote', '1', 'quote', '1', null));
        $this->hooks->QUOTE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);

        $data = array('quote_id' => 1);
        $this->hooks->QUOTE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
}
