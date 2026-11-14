<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\Quote\Service;
use Ksfraser\FrontAccounting\Quote\DTO\QuoteDTO;
use Ksfraser\FrontAccounting\Quote\Repository\QuoteRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
final class QuoteService {
    private $repo;
    public function __construct(?QuoteRepository $repo = null) { $this->repo = $repo ?? new QuoteRepository(); }
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        $row = $this->repo->findById($id);
        if ($row === null) {
            return array('dto' => new RelatedRecordDto('quote', '0', 'quote', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Quote #') . (string) $id);
        }
        $q = QuoteDTO::fromArray($row);
        $dto = $dto ?? new RelatedRecordDto('quote', (string) $q->id, 'quote', (string) $q->id, null);
        return array('dto' => $dto, 'fields' => array('quoteNumber' => $q->quoteNumber, 'quoteStatus' => $q->quoteStatus, 'amount' => $q->amount, 'validUntil' => $q->validUntil, 'customer' => $q->customerId), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_Quote/pages/quote_form.php?action=edit&quote_id=' . $q->id, 'label' => $q->getDisplayLabel());
    }
    public function listAll(): array {
        $rows = $this->repo->findAll();
        $results = array();
        foreach ($rows as $row) {
            $q = QuoteDTO::fromArray($row);
            $results[] = array('id' => $q->id, 'dto' => new RelatedRecordDto('quote', (string) $q->id, 'quote', (string) $q->id, null), 'fields' => array('quoteNumber' => $q->quoteNumber, 'quoteStatus' => $q->quoteStatus, 'amount' => $q->amount, 'validUntil' => $q->validUntil, 'customer' => $q->customerId), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_Quote/pages/quote_form.php?action=edit&quote_id=' . $q->id, 'label' => $q->getDisplayLabel());
        }
        return $results;
    }
    public function fieldMap(): array { return $this->labelMap(); }
    public function labelMap(): array {
        return array('quoteNumber' => _('Quote Number'), 'quoteStatus' => _('Quote Status'), 'amount' => _('Amount'), 'validUntil' => _('Valid Until'), 'customer' => _('Customer'));
    }
}
