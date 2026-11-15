<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\Quote\Tests\Unit;

use Ksfraser\FrontAccounting\Quote\Repository\QuoteRepository;
use PHPUnit\Framework\TestCase;

/**
 * Tests for QuoteRepository against stubbed FA db_* functions.
 *
 * Quotes are sales orders of quote type, so the SQL targets 0_sales_orders.
 *
 * @package Ksfraser\FrontAccounting\Quote\Tests\Unit
 * @since   1.0.0
 */
class QuoteRepositoryTest extends TestCase
{
    /** @var QuoteRepository */
    private $repo;

    protected function setUp(): void
    {
        $this->repo = new QuoteRepository();
        $GLOBALS['KSF_DB_LAST_SQL']   = null;
        $GLOBALS['KSF_DB_RESULT']     = false;
        $GLOBALS['KSF_DB_ROWS']       = array();
        $GLOBALS['KSF_DB_INSERT_ID']  = 1;
    }

    public function testFindAllReturnsEmptyWhenDbReturnsFalse(): void
    {
        $this->assertSame(array(), $this->repo->findAll());
    }

    public function testFindAllReturnsRows(): void
    {
        $GLOBALS['KSF_DB_RESULT'] = true;
        $GLOBALS['KSF_DB_ROWS']   = array(
            array('order_no' => 1, 'type' => 20, 'reference' => 'Q-100'),
            array('order_no' => 2, 'type' => 20, 'reference' => 'Q-101'),
        );

        $rows = $this->repo->findAll();

        $this->assertCount(2, $rows);
        $this->assertSame(1, $rows[0]['order_no']);
        $this->assertStringContainsString('FROM ' . TB_PREF . 'sales_orders so', $GLOBALS['KSF_DB_LAST_SQL']);
        $this->assertStringContainsString('WHERE so.type = 20', $GLOBALS['KSF_DB_LAST_SQL']);
        $this->assertStringContainsString('ORDER BY so.order_no DESC', $GLOBALS['KSF_DB_LAST_SQL']);
    }

    public function testFindByIdReturnsRow(): void
    {
        $GLOBALS['KSF_DB_RESULT'] = true;
        $GLOBALS['KSF_DB_ROWS']   = array(array('order_no' => 7, 'type' => 20, 'reference' => 'Q-7'));

        $row = $this->repo->findById(7);

        $this->assertSame(7, $row['order_no']);
        $this->assertStringContainsString('WHERE so.order_no = 7', $GLOBALS['KSF_DB_LAST_SQL']);
        $this->assertStringContainsString('AND so.type = 20', $GLOBALS['KSF_DB_LAST_SQL']);
    }

    public function testFindByIdReturnsNullWhenDbReturnsFalse(): void
    {
        $this->assertNull($this->repo->findById(7));
    }

    public function testSaveInsertsAndReturnsInsertId(): void
    {
        $GLOBALS['KSF_DB_RESULT']   = true;
        $GLOBALS['KSF_DB_INSERT_ID'] = 42;

        $data = array(
            'customer_id' => 'C100',
            'quoteNumber' => 'Q-99',
            'amount'      => '1250',
            'validUntil'  => '2026-03-31',
            'description' => 'Widgets',
        );

        $id = $this->repo->save($data);

        $this->assertSame(42, $id);
        $sql = $GLOBALS['KSF_DB_LAST_SQL'];
        $this->assertStringContainsString('INSERT INTO ' . TB_PREF . 'sales_orders', $sql);
        $this->assertStringContainsString("'Q-99'", $sql);
        $this->assertStringContainsString(', 20)', $sql);
    }

    public function testUpdateBuildsUpdateSql(): void
    {
        $this->repo->update(5, array(
            'reference' => 'Q-99',
            'total'     => '1250',
        ));

        $sql = $GLOBALS['KSF_DB_LAST_SQL'];
        $this->assertStringContainsString('UPDATE ' . TB_PREF . 'sales_orders', $sql);
        $this->assertStringContainsString("reference = 'Q-99'", $sql);
        $this->assertStringContainsString("total = '1250'", $sql);
        $this->assertStringContainsString('WHERE order_no = 5', $sql);
        $this->assertStringContainsString('AND type = 20', $sql);
    }

    public function testDeleteBuildsDeleteSql(): void
    {
        $this->repo->delete(5);

        $sql = $GLOBALS['KSF_DB_LAST_SQL'];
        $this->assertStringContainsString('DELETE FROM ' . TB_PREF . 'sales_orders', $sql);
        $this->assertStringContainsString('WHERE order_no = 5', $sql);
        $this->assertStringContainsString('AND type = 20', $sql);
    }
}
