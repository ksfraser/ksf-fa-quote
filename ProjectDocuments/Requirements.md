# Business Requirements — ksf_FA_Quote

**Package:** `ksfraser/ksf-fa-quote`
**Version:** `1.0.0`
**Namespace:** `Ksfraser\FrontAccounting\Quote\*`
**Module sequence:** QT (Quote)

---

## BR-QT-001 — Quote resolution ownership

**Status:** IMPLEMENTED

The system SHALL provide `ksf_FA_Quote` as the owning module for quote data
spun off from CRM Quotes tab. CRM defers to Quote for quote display rather
than owning quote info itself.

1. Quote SHALL own the `quote` type in the RelatedTo registry.
2. Quote SHALL answer `RELATED_TO_FIELDS` for the `quote` type.
3. Quote SHALL answer `QUOTE_RESOLVE` by building resolved DTOs from
   `0_ksf_crm_quotes` data.
4. Consuming modules MAY override by registering their own `QUOTE_RESOLVE`
   listener.

---

## BR-QT-002 — Quote display default

**Status:** IMPLEMENTED

The quote display default SHALL show Quote Number — Status — Amount.

1. `QuoteDTO::getDisplayLabel()` SHALL return non-empty fields joined with ` — `.
2. When all display fields are empty, return `Quote #<id>`.
3. All values SHALL be HTML-escaped at render time.

---

## BR-QT-003 — Resolved DTO for RelatedTo

**Status:** IMPLEMENTED

Quote SHALL build resolved display data (DTO + fields + labels + url) for RelatedTo display.

1. Resolved data wraps a `RelatedRecordDto` with resolved fields,
   overridable labels, and a URL.
2. `fieldMap()` returns the field name => display label mapping.
3. `listAll()` returns resolved quote data for summary table display.

---

## BR-QT-004 — Quote fields

**Status:** IMPLEMENTED

Quote SHALL store quote fields: number, status, amount, valid until,
customer, contact, description.

1. All fields stored in `0_ksf_crm_quotes`.
2. Default status is `draft`.

