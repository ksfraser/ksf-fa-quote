# RTM — ksf_FA_Quote

**Module:** `ksf_FA_Quote`
**Version:** `1.0.0`
**Requirement definitions:** `ProjectDocuments/Requirements.md`

| BR | Requirement | Implementation | Tests |
|----|-------------|----------------|-------|
| BR-QT-001 | Quote resolution ownership — owns `quote` type, answers RELATED_TO_FIELDS + QUOTE_RESOLVE | `hooks.php` (`hooks_ksf_FA_Quote::RELATED_TO_FIELDS`, `::QUOTE_RESOLVE`, `::QUOTE_FIELDS`), `QuoteService::resolveById` | (FA runtime only — hooks) |
| BR-QT-002 | Quote display default — Number — Status — Amount, fallback `Quote #<id>` | `QuoteDTO::getDisplayLabel()` | `QuoteDtoTest` |
| BR-QT-003 | Resolved DTO for RelatedTo — field map + listAll summary data | `QuoteService::fieldMap()`, `QuoteService::listAll()`, `hooks.php` `RELATED_TO_FIELDS` | (via related-to-core) |
| BR-QT-004 | Quote fields — number, status, amount, valid until, customer, contact, description stored as FA sales orders | `QuoteRepository` (`save`, `update`, `findAll`, `findById`), `QuoteDTO` | (FA runtime only — repository) |
