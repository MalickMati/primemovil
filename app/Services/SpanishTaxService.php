<?php

namespace App\Services;

class SpanishTaxService
{
    /**
     * Spanish Recargo de Equivalencia rates mapped to standard IVA rates.
     */
    public const RECARGO_MAP = [
        '21.00' => 5.20,
        '10.00' => 1.40,
        '4.00' => 0.50,
        '0.00' => 0.00,
    ];

    public static function recargoRateForIva(float $ivaRate, bool $applyRecargo): float
    {
        if (! $applyRecargo) {
            return 0.0;
        }

        $key = number_format($ivaRate, 2, '.', '');

        return self::RECARGO_MAP[$key] ?? 0.0;
    }

    /**
     * Compute line-item and invoice totals following Spanish AEAT rounding rules.
     */
    public static function calculateInvoiceTotals(
        array $rawItems,
        string $ivaRegime = 'general',
        bool $applyRecargo = false,
        float $irpfRate = 0.0
    ): array {
        $items = [];
        $subtotalSum = 0.0;
        $discountSum = 0.0;
        $ivaSum = 0.0;
        $recargoSum = 0.0;

        foreach ($rawItems as $index => $row) {
            $qty = max(0.01, (float) ($row['quantity'] ?? 1));
            $unitPrice = max(0, (float) ($row['unit_price'] ?? 0));
            $discountPct = min(100, max(0, (float) ($row['discount_percent'] ?? 0)));

            $grossLine = $qty * $unitPrice;
            $discountAmount = round($grossLine * ($discountPct / 100), 2);
            $lineSubtotal = round($grossLine - $discountAmount, 2);

            // Under ISP, REBU, or Exento, invoice IVA is 0%
            $ivaRate = in_array($ivaRegime, ['isp', 'rebu', 'exento'], true)
                ? 0.0
                : max(0, (float) ($row['iva_rate'] ?? 21.0));

            $recargoRate = in_array($ivaRegime, ['isp', 'rebu', 'exento'], true)
                ? 0.0
                : self::recargoRateForIva($ivaRate, $applyRecargo);

            $ivaAmount = round($lineSubtotal * ($ivaRate / 100), 2);
            $recargoAmount = round($lineSubtotal * ($recargoRate / 100), 2);
            $lineTotal = round($lineSubtotal + $ivaAmount + $recargoAmount, 2);

            $subtotalSum += $lineSubtotal;
            $discountSum += $discountAmount;
            $ivaSum += $ivaAmount;
            $recargoSum += $recargoAmount;

            $items[] = [
                'product_id' => ! empty($row['product_id']) ? (int) $row['product_id'] : null,
                'description' => trim((string) ($row['description'] ?? '')),
                'imei_serial' => ! empty($row['imei_serial']) ? trim((string) $row['imei_serial']) : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'discount_percent' => $discountPct,
                'iva_rate' => $ivaRate,
                'recargo_rate' => $recargoRate,
                'subtotal' => $lineSubtotal,
                'iva_amount' => $ivaAmount,
                'recargo_amount' => $recargoAmount,
                'total' => $lineTotal,
                'sort_order' => $index,
            ];
        }

        $subtotalSum = round($subtotalSum, 2);
        $ivaSum = round($ivaSum, 2);
        $recargoSum = round($recargoSum, 2);
        $irpfTotal = round($subtotalSum * (max(0, $irpfRate) / 100), 2);
        $grandTotal = round($subtotalSum + $ivaSum + $recargoSum - $irpfTotal, 2);

        return [
            'items' => $items,
            'subtotal' => $subtotalSum,
            'discount_total' => round($discountSum, 2),
            'iva_total' => $ivaSum,
            'recargo_total' => $recargoSum,
            'irpf_rate' => round(max(0, $irpfRate), 2),
            'irpf_total' => $irpfTotal,
            'total' => $grandTotal,
        ];
    }
}
