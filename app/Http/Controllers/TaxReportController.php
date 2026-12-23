<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\ShopContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaxReportController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        $quarter = min(4, max(1, (int) $request->query('quarter', ceil(now()->month / 3))));
        [$start, $end] = $this->quarterRange($year, $quarter);
        $activeCompanyId = ShopContext::activeCompanyId();

        $invoices = ShopContext::scopeQuery(
            Invoice::with(['contact', 'company'])
                ->whereIn('series', ['FAC', 'FS', 'REC'])
                ->where('status', '!=', 'cancelled')
                ->whereBetween('issue_date', [$start, $end]),
            'invoices'
        )->orderBy('issue_date')->get();

        $ivaRatesSummary = InvoiceItem::query()
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->when($activeCompanyId !== null, fn ($q) => $q->where('invoices.company_id', $activeCompanyId))
            ->whereIn('invoices.series', ['FAC', 'FS', 'REC'])
            ->where('invoices.status', '!=', 'cancelled')
            ->whereBetween('invoices.issue_date', [$start, $end])
            ->where('invoices.iva_regime', 'general')
            ->select(
                'invoice_items.iva_rate',
                DB::raw('SUM(invoice_items.subtotal) as base_imponible'),
                DB::raw('SUM(invoice_items.iva_amount) as cuota_iva'),
                DB::raw('SUM(invoice_items.recargo_amount) as cuota_recargo')
            )
            ->groupBy('invoice_items.iva_rate')
            ->orderByDesc('invoice_items.iva_rate')
            ->get();

        $specialRegimes = ShopContext::scopeQuery(
            Invoice::query()
                ->whereIn('series', ['FAC', 'FS', 'REC'])
                ->where('status', '!=', 'cancelled')
                ->whereBetween('issue_date', [$start, $end])
                ->where('iva_regime', '!=', 'general'),
            'invoices'
        )->select(
            'iva_regime',
            DB::raw('COUNT(*) as doc_count'),
            DB::raw('SUM(subtotal) as base_imponible')
        )->groupBy('iva_regime')->get();

        $totalBase = round((float) $invoices->sum('subtotal'), 2);
        $totalIva = round((float) $invoices->sum('iva_total'), 2);
        $totalRecargo = round((float) $invoices->sum('recargo_total'), 2);
        $totalIrpf = round((float) $invoices->sum('irpf_total'), 2);
        $totalFacturado = round((float) $invoices->sum('total'), 2);

        $company = ShopContext::activeCompany();

        return view('taxes.modelo303', compact(
            'company',
            'year',
            'quarter',
            'start',
            'end',
            'invoices',
            'ivaRatesSummary',
            'specialRegimes',
            'totalBase',
            'totalIva',
            'totalRecargo',
            'totalIrpf',
            'totalFacturado'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $year = (int) $request->query('year', now()->year);
        $quarter = min(4, max(1, (int) $request->query('quarter', ceil(now()->month / 3))));
        [$start, $end] = $this->quarterRange($year, $quarter);

        $invoices = ShopContext::scopeQuery(
            Invoice::with(['contact', 'company'])
                ->whereIn('series', ['FAC', 'FS', 'REC'])
                ->where('status', '!=', 'cancelled')
                ->whereBetween('issue_date', [$start, $end]),
            'invoices'
        )->orderBy('issue_date')->get();

        $filename = "primemovil_iva_Q{$quarter}_{$year}.csv";

        return response()->streamDownload(function () use ($invoices) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Tienda', 'Fecha', 'Número', 'Serie', 'Cliente', 'NIF/CIF', 'Régimen IVA', 'Base Imponible (€)', 'IVA (€)', 'Recargo Eq. (€)', 'Total (€)', 'Estado'], ';');

            foreach ($invoices as $inv) {
                fputcsv($out, [
                    $inv->company?->trade_name ?: $inv->company?->name ?? 'PrimeMovil',
                    $inv->issue_date->format('d/m/Y'),
                    str_replace('-', '', $inv->number),
                    $inv->series,
                    $inv->contact?->name ?? 'Cliente Contado',
                    $inv->contact?->tax_id ?? '-',
                    $inv->regimeLabel(),
                    number_format((float) $inv->subtotal, 2, ',', ''),
                    number_format((float) $inv->iva_total, 2, ',', ''),
                    number_format((float) $inv->recargo_total, 2, ',', ''),
                    number_format((float) $inv->total, 2, ',', ''),
                    $inv->statusMeta()['label'],
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function quarterRange(int $year, int $quarter): array
    {
        $start = Carbon::create($year, (($quarter - 1) * 3) + 1, 1)->startOfDay();
        $end = (clone $start)->addMonths(3)->subDay()->endOfDay();

        return [$start, $end];
    }
}
