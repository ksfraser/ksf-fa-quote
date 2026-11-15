<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\Quote\DTO;

/**
 * Quote — immutable value object wrapping quote data.
 *
 * @package Ksfraser\FrontAccounting\Quote\DTO
 * @since   1.0.0
 * @BABOK Related: BR-QT-002
 */
final class QuoteDTO {
    public $id;
    public $quoteNumber;
    public $quoteStatus;
    public $amount;
    public $validUntil;
    public $customerId;
    public $contactId;
    public $description;
    public $createdAt;
    /**
     * @BABOK Related: BR-QT-002
     */
    public function __construct(int $id, string $quoteNumber = '', string $quoteStatus = 'draft', string $amount = '0', string $validUntil = '', string $customerId = '', string $contactId = '', string $description = '', string $createdAt = '') {
        $this->id = $id; $this->quoteNumber = $quoteNumber; $this->quoteStatus = $quoteStatus; $this->amount = $amount;
        $this->validUntil = $validUntil; $this->customerId = $customerId; $this->contactId = $contactId;
        $this->description = $description; $this->createdAt = $createdAt;
    }
    /**
     * @BABOK Related: BR-QT-002
     */
    public function getDisplayLabel(): string {
        $parts = array();
        if ($this->quoteNumber !== '') { $parts[] = $this->quoteNumber; }
        if ($this->quoteStatus !== '') { $parts[] = $this->quoteStatus; }
        if ($this->amount !== '' && $this->amount !== '0') { $parts[] = $this->amount; }
        return $parts === [] ? _('Quote #') . (string) $this->id : implode(' — ', $parts);
    }
    /**
     * @BABOK Related: BR-QT-002
     */
    public function toArray(): array {
        return array('id' => $this->id, 'quote_number' => $this->quoteNumber, 'quote_status' => $this->quoteStatus, 'amount' => $this->amount, 'valid_until' => $this->validUntil, 'customer_id' => $this->customerId, 'contact_id' => $this->contactId, 'description' => $this->description, 'created_at' => $this->createdAt);
    }
    /**
     * @BABOK Related: BR-QT-002
     */
    public static function fromArray(array $data): self {
        return new self((int) ($data['id'] ?? 0), (string) ($data['quote_number'] ?? ''), (string) ($data['quote_status'] ?? 'draft'), (string) ($data['amount'] ?? '0'), (string) ($data['valid_until'] ?? ''), (string) ($data['customer_id'] ?? ''), (string) ($data['contact_id'] ?? ''), (string) ($data['description'] ?? ''), (string) ($data['created_at'] ?? ''));
    }
}
