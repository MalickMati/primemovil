<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\ShopContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $company = ShopContext::activeCompany();
        $activeCompanyId = ShopContext::activeCompanyId();
        $year = now()->year;
        $quarter = (int) ceil(now()->month / 3);
        $qStart = Carbon::create($year, (($quarter - 1) * 3) + 1, 1)->startOfDay();
        $qEnd = (clone $qStart)->addMonths(3)->subDay()->endOfDay();

        $salesQuery = ShopContext::scopeQuery(
            Invoice::whereIn('series', ['FAC', 'FS', 'REC'])->where('status', '!=', 'cancelled'),
            'invoices'
        );

        $totalInvoicedYear = (clone $salesQuery)->whereYear('issue_date', $year)->sum('total');
        $totalBaseYear = (clone $salesQuery)->whereYear('issue_date', $year)->sum('subtotal');
        $totalIvaQuarter = (clone $salesQuery)->whereBetween('issue_date', [$qStart, $qEnd])->sum('iva_total');
        $totalPending = (clone $salesQuery)
            ->whereIn('status', ['pending', 'partial'])
            ->selectRaw('COALESCE(SUM(total - paid_amount), 0) as pending')
            ->value('pending');
        $totalCollectedMonth = (clone $salesQuery)
            ->whereYear('issue_date', $year)
            ->whereMonth('issue_date', now()->month)
            ->sum('paid_amount');

        $overdueCount = ShopContext::scopeQuery(
            Invoice::whereIn('series', ['FAC', 'FS'])
                ->whereIn('status', ['pending', 'partial'])
                ->whereNotNull('due_date')
                ->where('due_date', '<', Carbon::today()),
            'invoices'
        )->count();

        $months = collect(range(5, 0))->map(function ($i) use ($salesQuery) {
            $date = now()->subMonths($i);
            $base = (clone $salesQuery)->whereYear('issue_date', $date->year)->whereMonth('issue_date', $date->month)->sum('subtotal');
            $iva = (clone $salesQuery)->whereYear('issue_date', $date->year)->whereMonth('issue_date', $date->month)->sum('iva_total');
            $collected = (clone $salesQuery)->whereYear('issue_date', $date->year)->whereMonth('issue_date', $date->month)->sum('paid_amount');

            return [
                'label' => ucfirst($date->translatedFormat('M Y')),
                'base' => round((float) $base, 2),
                'iva' => round((float) $iva, 2),
                'collected' => round((float) $collected, 2),
            ];
        });

        $ivaBreakdown = InvoiceItem::query()
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->when($activeCompanyId !== null, fn ($q) => $q->where('invoices.company_id', $activeCompanyId))
            ->whereIn('invoices.series', ['FAC', 'FS', 'REC'])
            ->where('invoices.status', '!=', 'cancelled')
            ->whereYear('invoices.issue_date', $year)
            ->select(
                'invoice_items.iva_rate',
                DB::raw('SUM(invoice_items.subtotal) as base_sum'),
                DB::raw('SUM(invoice_items.iva_amount) as iva_sum')
            )
            ->groupBy('invoice_items.iva_rate')
            ->orderByDesc('invoice_items.iva_rate')
            ->get();

        $categoryBreakdown = InvoiceItem::query()
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->leftJoin('products', 'products.id', '=', 'invoice_items.product_id')
            ->when($activeCompanyId !== null, fn ($q) => $q->where('invoices.company_id', $activeCompanyId))
            ->whereIn('invoices.series', ['FAC', 'FS', 'REC'])
            ->where('invoices.status', '!=', 'cancelled')
            ->whereYear('invoices.issue_date', $year)
            ->select(
                DB::raw("COALESCE(products.category, 'otros') as category"),
                DB::raw('SUM(invoice_items.subtotal) as total_base')
            )
            ->groupBy('category')
            ->get();

        $recentInvoices = ShopContext::scopeQuery(Invoice::with(['contact', 'company']), 'invoices')
            ->latest('issue_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'company',
            'activeCompanyId',
            'year',
            'quarter',
            'totalInvoicedYear',
            'totalBaseYear',
            'totalIvaQuarter',
            'totalPending',
            'totalCollectedMonth',
            'overdueCount',
            'months',
            'ivaBreakdown',
            'categoryBreakdown',
            'recentInvoices'
        ));
    }
}
