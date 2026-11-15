<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\Tests\Unit;

use Ksfraser\FrontAccounting\Quote\Repository\QuoteRepository;
use Ksfraser\FrontAccounting\Quote\Service\QuoteService;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;

/**
 * Tests for QuoteService backed by the real repository and stubbed FA
 * db_* functions.
 *
 * @package Ksfraser\FrontAccounting\Quote\Tests\Unit
 * @since   1.0.0
 */
class QuoteServiceTest extends TestCase
{
    /** @var QuoteService */
    private $service;

    protected function setUp(): void
    {
        $this->service = new QuoteService(new QuoteRepository());
        $GLOBALS['KSF_DB_RESULT']   = false;
        $GLOBALS['KSF_DB_ROWS']     = array();
    }

    private function quoteRow(array $overrides = array()): array
    {
        return array_merge(array(
            'id'            => 1,
            'quote_number'  => 'Q-100',
            'quote_status'  => 'draft',
            'amount'        => '1250',
            'valid_until'   => '2026-03-31',
            'customer_id'   => 'C100',
            'contact_id'    => 'P5',
            'description'   => 'Widgets',
            'created_at'    => '',
        ), $overrides);
    }

    public function testResolveByIdNotFoundReturnsEmptyStructure(): void
    {
        $result = $this->service->resolveById(999);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('dto', $result);
        $this->assertArrayHasKey('fields', $result);
        $this->assertArrayHasKey('labels', $result);
        $this->assertArrayHasKey('url', $result);
        $this->assertArrayHasKey('label', $result);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('quote', $result['dto']->lhsType);
        $this->assertSame('0', $result['dto']->lhsId);
        $this->assertSame('#', $result['url']);
        $this->assertSame('Quote #999', $result['label']);
        $this->assertSame(array(
            'quoteNumber' => 'Quote Number',
            'quoteStatus' => 'Quote Status',
            'amount'      => 'Amount',
            'validUntil'  => 'Valid Until',
            'customer'    => 'Customer',
        ), $result['fields']);
        $this->assertSame($result['fields'], $result['labels']);
    }

    public function testResolveByIdFoundReturnsPopulatedStructure(): void
    {
        $GLOBALS['KSF_DB_RESULT'] = true;
        $GLOBALS['KSF_DB_ROWS']   = array($this->quoteRow(array(
            'quote_number' => 'Q-100',
            'quote_status' => 'sent',
            'amount'       => '1250',
            'valid_until'  => '2026-03-31',
            'customer_id'  => 'C100',
        )));

        $result = $this->service->resolveById(1);

        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('1', $result['dto']->lhsId);
        $this->assertSame('Q-100', $result['fields']['quoteNumber']);
        $this->assertSame('sent', $result['fields']['quoteStatus']);
        $this->assertSame('1250', $result['fields']['amount']);
        $this->assertSame('2026-03-31', $result['fields']['validUntil']);
        $this->assertSame('C100', $result['fields']['customer']);
        $this->assertStringContainsString('quote_id=1', $result['url']);
        $this->assertSame('Q-100 — sent — 1250', $result['label']);
    }

    public function testListAllReturnsEmptyOutsideFA(): void
    {
        $this->assertSame(array(), $this->service->listAll());
    }

    public function testListAllReturnsRows(): void
    {
        $GLOBALS['KSF_DB_RESULT'] = true;
        $GLOBALS['KSF_DB_ROWS']   = array(
            $this->quoteRow(array('id' => 1, 'quote_number' => 'Q-1')),
            $this->quoteRow(array('id' => 2, 'quote_number' => 'Q-2')),
        );

        $results = $this->service->listAll();

        $this->assertCount(2, $results);
        $this->assertSame('1', $results[0]['dto']->lhsId);
        $this->assertSame('Q-1', $results[0]['fields']['quoteNumber']);
        $this->assertSame('2', $results[1]['dto']->lhsId);
        $this->assertSame('Q-2', $results[1]['fields']['quoteNumber']);
    }

    public function testFieldMapAndLabelMapReturnExpectedLabels(): void
    {
        $expected = array(
            'quoteNumber' => 'Quote Number',
            'quoteStatus' => 'Quote Status',
            'amount'      => 'Amount',
            'validUntil'  => 'Valid Until',
            'customer'    => 'Customer',
        );
        $this->assertSame($expected, $this->service->fieldMap());
        $this->assertSame($expected, $this->service->labelMap());
    }
}
