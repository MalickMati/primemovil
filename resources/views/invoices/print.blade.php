<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ str_replace('-', '', $invoice->number) }} · {{ $company->name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    @php
        $defaultFormat = request('format', $invoice->series === 'FS' || $invoice->series === 'ALB' ? 'ticket80' : 'a4');
        if (! in_array($defaultFormat, ['a4', 'ticket80'], true)) {
            $defaultFormat = 'ticket80';
        }
        $cleanNumber = str_replace('-', '', $invoice->number);
        $isAlbaran = $invoice->series === 'ALB' || ((float) $invoice->iva_total === 0.0 && ! in_array($invoice->series, ['PRE', 'REC'], true));
        $docTitle = $isAlbaran ? 'Albarán' : match ($invoice->series) {
            'FS' => 'Factura Simplificada',
            'REC' => 'Factura Rectificativa',
            'PRE' => 'Presupuesto',
            default => 'Factura',
        };
    @endphp
    <style>
        *, *::before, *::after { -webkit-user-select: none; -moz-user-select: none; user-select: none; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        [x-cloak] { display: none !important; }

        .thermal-paper {
            width: 76mm;
            font-size: 11px;
            color: #000 !important;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.35;
        }
        .thermal-divider { border-top: 1px solid #000; }
        .thermal-dashed { border-top: 1px dashed #000; }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; margin: 0 !important; }
            .print-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; }
        }
    </style>
    <style id="dynamic-page-style">
        @if ($defaultFormat === 'ticket80')
            @page { size: 80mm auto; margin: 2mm; }
        @else
            @page { size: A4 portrait; margin: 12mm; }
        @endif
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-6"
      x-data="{
          format: '{{ $defaultFormat }}',
          setFormat(f) {
              this.format = f;
              const styleEl = document.getElementById('dynamic-page-style');
              styleEl.textContent = f === 'ticket80'
                  ? '@page { size: 80mm auto; margin: 2mm; }'
                  : '@page { size: A4 portrait; margin: 12mm; }';
          }
      }">

    <!-- Print Toolbar -->
    <div class="max-w-3xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3 no-print px-4">
        <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 shadow-xs text-xs font-semibold">
            <button type="button" @click="setFormat('ticket80')"
                    :class="format === 'ticket80' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3 py-1.5 rounded-lg transition">
                Ticket 80mm
            </button>
            <button type="button" @click="setFormat('a4')"
                    :class="format === 'a4' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3 py-1.5 rounded-lg transition">
                A4 Estándar
            </button>
        </div>

        <button onclick="window.print()"
                class="px-4 py-2 rounded-lg bg-[#F4C414] hover:bg-[#DFAF0A] text-[#0A1622] text-sm font-semibold shadow-sm transition">
            Imprimir / Guardar PDF
        </button>
    </div>

    <!-- A4 LAYOUT (Holded Style) -->
    <div x-show="format === 'a4'" x-cloak class="print-sheet max-w-3xl mx-auto bg-white p-10 shadow-sm border border-slate-200">
        <div class="flex justify-between items-start border-b border-slate-200 pb-6 mb-8">
            <div>
                <div class="text-3xl font-bold tracking-tight text-slate-900">{{ $docTitle }}</div>
                <div class="mt-2 space-y-0.5 text-sm text-slate-600">
                    <div>Número <span class="font-bold text-slate-900">#{{ $cleanNumber }}</span></div>
                    <div>Fecha <span class="font-medium text-slate-900 tabular-nums">{{ $invoice->issue_date->format('d/m/Y') }}</span></div>
                    @if ($invoice->due_date)
                        <div>Vencimiento <span class="tabular-nums">{{ $invoice->due_date->format('d/m/Y') }}</span></div>
                    @endif
                </div>
            </div>
            <div class="text-right flex flex-col items-end">
                <img src="{{ asset('logo.png') }}" alt="{{ $company->name }}" class="w-12 h-12 object-contain mb-1">
                <div class="text-lg font-bold text-slate-900">{{ $company->name }}</div>
                <div class="text-xs text-slate-500 mt-1">NIF/CIF: {{ $company->tax_id }}</div>
                <div class="text-xs text-slate-500">{{ $company->address }}</div>
                <div class="text-xs text-slate-500">{{ $company->postal_code }} {{ $company->city }} ({{ $company->province }})</div>
                <div class="text-xs text-slate-500">{{ $company->email }} · {{ $company->phone }}</div>
            </div>
        </div>

        <div class="mb-8 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Para</div>
            @if ($invoice->contact)
                <div class="font-bold text-slate-900">{{ $invoice->contact->name }}</div>
                <div class="text-xs text-slate-600 mt-0.5">
                    @if ($invoice->contact->tax_id) NIF/CIF: <span class="font-mono">{{ $invoice->contact->tax_id }}</span> · @endif
                    {{ $invoice->contact->address }} {{ $invoice->contact->postal_code }} {{ $invoice->contact->city }}
                </div>
            @else
                <div class="font-bold text-slate-900">Cliente Contado</div>
            @endif
        </div>

        <table class="w-full text-sm mb-8">
            <thead class="border-b-2 border-slate-900 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-2 text-left">Concepto</th>
                    <th class="py-2 text-right">Cant.</th>
                    <th class="py-2 text-right">Precio</th>
                    <th class="py-2 text-right">Dto</th>
                    <th class="py-2 text-right">IVA</th>
                    <th class="py-2 text-right">Importe</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($invoice->items as $item)
                    <tr>
                        <td class="py-3">
                            <div class="font-medium text-slate-900">{{ $item->description }}</div>
                            @if ($item->imei_serial)
                                <div class="text-xs text-slate-500 font-mono">IMEI / Nº Serie: {{ $item->imei_serial }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->quantity, 2, ',', '.') }}</td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->unit_price, 2, ',', '.') }} €</td>
                        <td class="py-3 text-right tabular-nums">{{ (float) $item->discount_percent > 0 ? number_format((float) $item->discount_percent, 0).'%' : '-' }}</td>
                        <td class="py-3 text-right tabular-nums">{{ number_format((float) $item->iva_rate, 0) }}%</td>
                        <td class="py-3 text-right font-semibold tabular-nums">{{ number_format((float) $item->subtotal, 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-between items-start gap-8 mb-8">
            <div class="flex-1 text-xs text-slate-500 space-y-2">
                @if ($invoice->iva_regime === 'rebu')
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 font-medium text-slate-700">
                        Régimen Especial de los Bienes Usados (REBU) · Art. 135-139 Ley 37/1992. IVA incluido en el precio.
                    </div>
                @endif
                @if ($invoice->notes)
                    <div class="pt-1">{{ $invoice->notes }}</div>
                @endif
            </div>

            <div class="w-64 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">Base Imponible</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Cuota IVA</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->iva_total, 2, ',', '.') }} €</span>
                </div>
                @if ((float) $invoice->recargo_total > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-600">Recargo Equivalencia</span>
                        <span class="tabular-nums">{{ number_format((float) $invoice->recargo_total, 2, ',', '.') }} €</span>
                    </div>
                @endif
                @if ((float) $invoice->irpf_total > 0)
                    <div class="flex justify-between text-rose-600">
                        <span>IRPF (-{{ number_format((float) $invoice->irpf_rate, 0) }}%)</span>
                        <span class="tabular-nums">-{{ number_format((float) $invoice->irpf_total, 2, ',', '.') }} €</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold text-slate-900 pt-2 border-t-2 border-slate-900">
                    <span>TOTAL</span>
                    <span class="tabular-nums">{{ number_format((float) $invoice->total, 2, ',', '.') }} €</span>
                </div>
            </div>
        </div>

        @if ($company->invoice_footer)
            <div class="pt-6 border-t border-slate-200 text-[11px] text-slate-400 text-center">
                {{ $company->invoice_footer }}
            </div>
        @endif
    </div>

    <!-- 80MM THERMAL LAYOUT -->
    <div x-show="format === 'ticket80'" x-cloak class="print-sheet thermal-paper mx-auto bg-white p-3.5 shadow-sm border border-slate-200">
        <div class="pb-2.5">
            <div class="text-[20px] font-bold tracking-tight text-black leading-tight">{{ $docTitle }}</div>
            <div class="mt-1 space-y-0.5 text-[11px]">
                <div><span class="text-black/70">Número</span> <span class="font-bold">#{{ $cleanNumber }}</span></div>
                <div><span class="text-black/70">Fecha</span> <span class="font-semibold tabular-nums">{{ $invoice->issue_date->format('d/m/Y') }}</span></div>
                @if ($invoice->due_date)
                    <div><span class="text-black/70">Vencimiento</span> <span class="tabular-nums">{{ $invoice->due_date->format('d/m/Y') }}</span></div>
                @endif
            </div>
        </div>

        <div class="thermal-divider my-2"></div>

        <div class="space-y-2 text-[10.5px]">
            <div>
                <div class="font-bold uppercase text-[9px] tracking-wider text-black/60">De</div>
                <div class="font-bold text-[11.5px]">{{ $company->name }}</div>
                <div>NIF/CIF: {{ $company->tax_id }}</div>
                @if ($company->address)
                    <div>{{ $company->address }}</div>
                @endif
                <div>{{ $company->postal_code }} {{ $company->city }}</div>
                @if ($company->phone)
                    <div>Tel: {{ $company->phone }}</div>
                @endif
            </div>

            <div>
                <div class="font-bold uppercase text-[9px] tracking-wider text-black/60">Para</div>
                <div class="font-bold">{{ $invoice->contact?->name ?? 'Cliente Contado' }}</div>
                @if ($invoice->contact?->tax_id)
                    <div>NIF/CIF: {{ $invoice->contact->tax_id }}</div>
                @endif
                @if ($invoice->contact?->address)
                    <div>{{ $invoice->contact->address }} {{ $invoice->contact->postal_code }} {{ $invoice->contact->city }}</div>
                @endif
            </div>
        </div>

        <div class="thermal-divider my-2.5"></div>

        <div class="space-y-2">
            <div class="flex justify-between font-bold uppercase text-[9px] tracking-wider text-black/70 pb-1 border-b border-black/20">
                <span>Concepto</span>
                <span>Importe</span>
            </div>
            @foreach ($invoice->items as $item)
                <div class="pb-1.5 border-b border-dashed border-black/20 last:border-0 last:pb-0">
                    <div class="font-semibold break-words">{{ $item->description }}</div>
                    @if ($item->imei_serial)
                        <div class="text-[9.5px] font-mono">IMEI/S: {{ $item->imei_serial }}</div>
                    @endif
                    <div class="flex justify-between tabular-nums text-[10.5px] mt-0.5">
                        <span>
                            {{ rtrim(rtrim(number_format((float) $item->quantity, 2, ',', '.'), '0'), ',') }}
                            × {{ number_format((float) $item->unit_price, 2, ',', '.') }} €
                            · IVA {{ number_format((float) $item->iva_rate, 0) }}%
                        </span>
                        <span class="font-bold">{{ number_format((float) $item->total, 2, ',', '.') }} €</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="thermal-divider my-2.5"></div>

        <div class="space-y-1 tabular-nums text-[11px]">
            <div class="flex justify-between">
                <span>Base imponible</span>
                <span>{{ number_format((float) $invoice->subtotal, 2, ',', '.') }} €</span>
            </div>
            <div class="flex justify-between">
                <span>IVA</span>
                <span>{{ number_format((float) $invoice->iva_total, 2, ',', '.') }} €</span>
            </div>
            @if ((float) $invoice->recargo_total > 0)
                <div class="flex justify-between">
                    <span>Recargo Eq.</span>
                    <span>{{ number_format((float) $invoice->recargo_total, 2, ',', '.') }} €</span>
                </div>
            @endif
            @if ((float) $invoice->irpf_total > 0)
                <div class="flex justify-between">
                    <span>IRPF (-{{ number_format((float) $invoice->irpf_rate, 0) }}%)</span>
                    <span>-{{ number_format((float) $invoice->irpf_total, 2, ',', '.') }} €</span>
                </div>
            @endif
            <div class="thermal-divider my-1.5"></div>
            <div class="flex justify-between font-bold text-[15px] pt-0.5">
                <span>Total</span>
                <span>{{ number_format((float) $invoice->total, 2, ',', '.') }} €</span>
            </div>
            <div class="flex justify-between text-[10px] text-black/70 pt-0.5">
                <span>Forma de pago</span>
                <span>{{ ucfirst($invoice->payment_method) }}</span>
            </div>
        </div>

        @if (in_array($invoice->iva_regime, ['rebu', 'exento'], true))
            <div class="thermal-dashed my-2"></div>
            <div class="text-center font-semibold text-[9.5px]">
                @if ($invoice->iva_regime === 'rebu')
                    REBU · IVA incluido en el precio
                @else
                    Operación exenta de IVA
                @endif
            </div>
        @endif

        <div class="thermal-dashed my-2.5"></div>

        <div class="text-center space-y-1 text-[9.5px]">
            @if ($invoice->notes)
                <div>{{ $invoice->notes }}</div>
            @endif
            <div class="font-bold">¡Gracias por su compra en {{ $company->trade_name ?: $company->name }}!</div>
            <div>Conserve este ticket como garantía</div>
        </div>
    </div>
</body>
</html>
