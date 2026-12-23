<?php

namespace Tests\Unit;

use App\Services\SpanishTaxService;
use PHPUnit\Framework\TestCase;

class SpanishTaxServiceTest extends TestCase
{
    public function test_calculates_general_iva_and_recargo_de_equivalencia(): void
    {
        $calc = SpanishTaxService::calculateInvoiceTotals([
            [
                'description' => 'iPhone 16 Pro 256GB',
                'quantity' => 1,
                'unit_price' => 1000,
                'discount_percent' => 0,
                'iva_rate' => 21,
            ],
        ], 'general', true, 0);

        $this->assertEquals(1000.00, $calc['subtotal']);
        $this->assertEquals(210.00, $calc['iva_total']);
        $this->assertEquals(52.00, $calc['recargo_total']);
        $this->assertEquals(1262.00, $calc['total']);
    }

    public function test_calculates_isp_and_rebu_zero_iva(): void
    {
        $isp = SpanishTaxService::calculateInvoiceTotals([
            [
                'description' => 'Lote Xiaomi B2B',
                'quantity' => 5,
                'unit_price' => 200,
                'discount_percent' => 10,
                'iva_rate' => 21,
            ],
        ], 'isp', false, 0);

        $this->assertEquals(900.00, $isp['subtotal']);
        $this->assertEquals(100.00, $isp['discount_total']);
        $this->assertEquals(0.00, $isp['iva_total']);
        $this->assertEquals(900.00, $isp['total']);
    }
}
