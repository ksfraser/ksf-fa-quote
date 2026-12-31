<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\Quote\Tests\Unit;
use Ksfraser\FrontAccounting\Quote\DTO\QuoteDTO;
use PHPUnit\Framework\TestCase;
class QuoteDtoTest extends TestCase {
    public function testGetDisplayLabel(): void {
        $dto = new QuoteDTO(7, 'Q-1001', 'sent', '5000', '2026-12-01', 'C001', '12', 'Description', '');
        $this->assertSame('Q-1001 — sent — 5000', $dto->getDisplayLabel());
    }
    public function testGetDisplayLabelMinimal(): void {
        $dto = new QuoteDTO(3, '', '', '', '', '', '', '', '');
        $this->assertSame('Quote #3', $dto->getDisplayLabel());
    }
    public function testToArrayShape(): void {
        $dto = new QuoteDTO(7, 'Q-1001', 'sent', '5000', '2026-12-01', 'C001', '12', 'Description', '');
        $array = $dto->toArray();
        $this->assertSame(7, $array['id']);
        $this->assertSame('Q-1001', $array['quote_number']);
        $this->assertSame('sent', $array['quote_status']);
        $this->assertSame('5000', $array['amount']);
    }
    public function testFromArrayReconstructs(): void {
        $dto = QuoteDTO::fromArray(array('id' => 9, 'quote_number' => 'Q-1002', 'quote_status' => 'draft', 'amount' => '10000', 'valid_until' => '2026-11-01', 'customer_id' => 'C002', 'contact_id' => '5', 'description' => 'Notes', 'created_at' => '2026-01-01'));
        $this->assertSame(9, $dto->id);
        $this->assertSame('Q-1002', $dto->quoteNumber);
        $this->assertSame('draft', $dto->quoteStatus);
        $this->assertSame('10000', $dto->amount);
    }
}
