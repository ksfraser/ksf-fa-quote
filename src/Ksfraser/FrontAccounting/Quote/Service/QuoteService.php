<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\Quote\Service;
use Ksfraser\FrontAccounting\Quote\DTO\QuoteDTO;
use Ksfraser\FrontAccounting\Quote\Repository\QuoteRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;

/**
 * QuoteService — use-case layer for quote resolution and display.
 *
 * Composes QuoteRepository and builds resolved DTOs for RelatedTo display.
 * Quote is the owning module for quote data; consuming modules override by
 * registering their own QUOTE_RESOLVE listener.
 *
 * @package Ksfraser\FrontAccounting\Quote\Service
 * @since   1.0.0
 * @BABOK Related: BR-QT-001
 */
final class QuoteService {
    private $repo;
    /**
     * @BABOK Related: BR-QT-001
     */
    public function __construct(?QuoteRepository $repo = null) { $this->repo = $repo ?? new QuoteRepository(); }
    /**
     * @BABOK Related: BR-QT-001
     */
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        $row = $this->repo->findById($id);
        if ($row === null) {
            return array('dto' => new RelatedRecordDto('quote', '0', 'quote', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Quote #') . (string) $id);
        }
        $q = QuoteDTO::fromArray($row);
        $dto = $dto ?? new RelatedRecordDto('quote', (string) $q->id, 'quote', (string) $q->id, null);
        return array('dto' => $dto, 'fields' => array('quoteNumber' => $q->quoteNumber, 'quoteStatus' => $q->quoteStatus, 'amount' => $q->amount, 'validUntil' => $q->validUntil, 'customer' => $q->customerId), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_Quote/pages/quote_form.php?action=edit&quote_id=' . $q->id, 'label' => $q->getDisplayLabel());
    }
    /**
     * @BABOK Related: BR-QT-003
     */
    public function listAll(): array {
        $rows = $this->repo->findAll();
        $results = array();
        foreach ($rows as $row) {
            $q = QuoteDTO::fromArray($row);
            $results[] = array('id' => $q->id, 'dto' => new RelatedRecordDto('quote', (string) $q->id, 'quote', (string) $q->id, null), 'fields' => array('quoteNumber' => $q->quoteNumber, 'quoteStatus' => $q->quoteStatus, 'amount' => $q->amount, 'validUntil' => $q->validUntil, 'customer' => $q->customerId), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_Quote/pages/quote_form.php?action=edit&quote_id=' . $q->id, 'label' => $q->getDisplayLabel());
        }
        return $results;
    }
    /**
     * @BABOK Related: BR-QT-003
     */
    public function fieldMap(): array { return $this->labelMap(); }
    public function labelMap(): array {
        return array('quoteNumber' => _('Quote Number'), 'quoteStatus' => _('Quote Status'), 'amount' => _('Amount'), 'validUntil' => _('Valid Until'), 'customer' => _('Customer'));
    }
}
