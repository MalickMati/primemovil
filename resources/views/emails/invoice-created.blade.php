<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->seriesLabel() }} #{{ str_replace('-', '', $invoice->number) }}</title>
</head>
<body style="margin:0;padding:24px;background:#F5F7FA;font-family:Inter,Arial,sans-serif;color:#1E293B;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E6E9F0;border-radius:12px;overflow:hidden;">
        <div style="background:#1B2032;color:#FFFFFF;padding:24px;">
            <div style="font-size:18px;font-weight:700;">{{ $company->name }}</div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:4px;">NIF/CIF: {{ $company->tax_id }} · {{ $company->city }}</div>
        </div>

        <div style="padding:24px;">
            <div style="font-size:22px;font-weight:700;color:#0F172A;">{{ $invoice->seriesLabel() }}</div>
            <div style="font-size:13px;color:#475569;margin-top:4px;">
                Número <strong>#{{ str_replace('-', '', $invoice->number) }}</strong> · Fecha {{ $invoice->issue_date->format('d/m/Y') }}
            </div>

            <p style="font-size:14px;color:#334155;margin-top:20px;">
                Hola <strong>{{ $invoice->contact?->name ?? 'Cliente' }}</strong>,<br>
                Adjuntamos el detalle de tu documento generado por <strong>{{ $company->name }}</strong>.
            </p>

            <table style="width:100%;border-collapse:collapse;margin-top:16px;font-size:13px;">
                <thead>
                    <tr style="border-bottom:2px solid #E2E8F0;text-align:left;color:#64748B;">
                        <th style="padding:8px 0;">Concepto</th>
                        <th style="padding:8px 0;text-align:right;">Cant.</th>
                        <th style="padding:8px 0;text-align:right;">IVA</th>
                        <th style="padding:8px 0;text-align:right;">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr style="border-bottom:1px solid #F1F5F9;">
                            <td style="padding:10px 0;">
                                <div style="font-weight:600;color:#0F172A;">{{ $item->description }}</div>
                                @if ($item->imei_serial)
                                    <div style="font-size:11px;color:#64748B;">IMEI/S: {{ $item->imei_serial }}</div>
                                @endif
                            </td>
                            <td style="padding:10px 0;text-align:right;">{{ number_format((float) $item->quantity, 2, ',', '.') }}</td>
                            <td style="padding:10px 0;text-align:right;">{{ number_format((float) $item->iva_rate, 0) }}%</td>
                            <td style="padding:10px 0;text-align:right;font-weight:600;">{{ number_format((float) $item->total, 2, ',', '.') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:20px;padding-top:14px;border-top:1px solid #E2E8F0;font-size:13px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span style="color:#64748B;">Base Imponible:</span>
                    <strong>{{ number_format((float) $invoice->subtotal, 2, ',', '.') }} €</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span style="color:#64748B;">IVA:</span>
                    <strong>{{ number_format((float) $invoice->iva_total, 2, ',', '.') }} €</strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:16px;color:#FF3B5C;font-weight:700;">
                    <span>TOTAL:</span>
                    <span>{{ number_format((float) $invoice->total, 2, ',', '.') }} €</span>
                </div>
            </div>
        </div>

        <div style="background:#F8FAFC;padding:16px 24px;font-size:11px;color:#64748B;text-align:center;border-top:1px solid #E6E9F0;">
            {{ $company->name }} · {{ $company->address }}, {{ $company->postal_code }} {{ $company->city }} · {{ $company->phone }}
        </div>
    </div>
</body>
</html>
