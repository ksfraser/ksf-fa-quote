<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\Repository;

use Ksfraser\FrontAccounting\Quote\DTO\QuoteDTO;

/**
 * QuoteRepository — wraps FA's native sales order / quote functions.
 *
 * FA already has quotes as sales orders (quote type). This repository does NOT
 * create its own table; it reads through FA's native db_* functions against
 * `0_sales_orders` (quotes are sales orders with quote type).
 *
 * @package Ksfraser\FrontAccounting\Quote\Repository
 * @since   1.0.0
 * @BABOK Related: BR-QT-004
 */
final class QuoteRepository
{
    /** @var int FA sales order type for quotes (ST_SALESQUOTE or equivalent) */
    private $quoteType = 20; // ST_SALESQUOTE — verify against FA constants

    /**
     * @BABOK Related: BR-QT-004
     */
    public function findAll(): array
    {
        if (!function_exists('db_query') || !defined('TB_PREF')) {
            return array();
        }

        $sql = "SELECT so.*, dm.name AS customer_name FROM " . TB_PREF . "sales_orders so"
            . " LEFT JOIN " . TB_PREF . "debtors_master dm ON so.debtor_no = dm.debtor_no"
            . " WHERE so.type = " . (int) $this->quoteType
            . " ORDER BY so.order_no DESC";

        $result = db_query($sql, 'Could not load quotes');
        if ($result === false) {
            return array();
        }

        $rows = array();
        while (($row = db_fetch_assoc($result)) !== false && $row !== null) {
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * @BABOK Related: BR-QT-004
     */
    public function findById(int $id): ?array
    {
        if (!function_exists('db_query') || !defined('TB_PREF')) {
            return null;
        }

        $sql = "SELECT so.*, dm.name AS customer_name FROM " . TB_PREF . "sales_orders so"
            . " LEFT JOIN " . TB_PREF . "debtors_master dm ON so.debtor_no = dm.debtor_no"
            . " WHERE so.order_no = " . (int) $id
            . " AND so.type = " . (int) $this->quoteType;
        $result = db_query($sql, 'Could not load quote');
        if ($result === false) {
            return null;
        }
        $row = db_fetch_assoc($result);
        return $row === false ? null : $row;
    }

    /**
     * @BABOK Related: BR-QT-004
     */
    public function save(array $data): int
    {
        if (!function_exists('db_query') || !defined('TB_PREF')) {
            return 0;
        }

        // Create a quote as a sales order via FA's native add_sales_order if available,
        // otherwise direct insert into sales_orders with quote type.
        if (function_exists('add_sales_order')) {
            try {
                return add_sales_order(
                    $data['customer_id'] ?? '',
                    $data['quoteNumber'] ?? '',
                    $data['amount'] ?? '0',
                    $data['validUntil'] ?? '',
                    $data['description'] ?? ''
                );
            } catch (\Throwable $e) {
                return 0;
            }
        }

        $sql = "INSERT INTO " . TB_PREF . "sales_orders (
                debtor_no, reference, total, ord_date, delivery_date, type)
            VALUES ("
            . $this->escape($data['customer_id'] ?? '') . ", "
            . $this->escape($data['quoteNumber'] ?? '') . ", "
            . $this->escape($data['amount'] ?? '0') . ", "
            . $this->escape($data['validUntil'] ?? '') . ", "
            . $this->escape($data['validUntil'] ?? '') . ", "
            . (int) $this->quoteType . ")";
        db_query($sql, 'Could not save quote');
        return db_insert_id();
    }

    /**
     * @BABOK Related: BR-QT-004
     */
    public function update(int $id, array $data): void
    {
        if (!function_exists('db_query') || !defined('TB_PREF')) {
            return;
        }

        $sets = [];
        foreach (['reference', 'total', 'ord_date', 'delivery_date'] as $col) {
            if (array_key_exists($col, $data)) {
                $sets[] = "$col = " . $this->escape($data[$col]);
            }
        }
        if (empty($sets)) {
            return;
        }
        $sql = "UPDATE " . TB_PREF . "sales_orders"
            . " SET " . implode(', ', $sets)
            . " WHERE order_no = " . (int) $id
            . " AND type = " . (int) $this->quoteType;
        db_query($sql, 'Could not update quote');
    }

    /**
     * @BABOK Related: BR-QT-004
     */
    public function delete(int $id): void
    {
        if (!function_exists('db_query') || !defined('TB_PREF')) {
            return;
        }
        $sql = "DELETE FROM " . TB_PREF . "sales_orders"
            . " WHERE order_no = " . (int) $id
            . " AND type = " . (int) $this->quoteType;
        db_query($sql, 'Could not delete quote');
    }

    private function escape($value): string
    {
        return function_exists('db_escape') ? db_escape($value) : addslashes((string) $value);
    }
}
