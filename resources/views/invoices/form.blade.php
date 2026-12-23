@extends('layouts.app')
@section('title', $invoice->exists ? "Editar {$invoice->number}" : 'Nuevo Documento')
@section('page_title', $invoice->exists ? "Editar {$invoice->number}" : "Nuevo Documento ({$invoice->number})")

@section('content')
@php
    $initialItems = old('items', $invoice->exists
        ? $invoice->items->map(fn ($i) => [
            'product_id' => $i->product_id,
            'description' => $i->description,
            'imei_serial' => $i->imei_serial,
            'quantity' => (float) $i->quantity,
            'unit_price' => (float) $i->unit_price,
            'discount_percent' => (float) $i->discount_percent,
            'iva_rate' => (float) $i->iva_rate,
        ])->toArray()
        : [[
            'product_id' => '',
            'description' => '',
            'imei_serial' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'discount_percent' => 0,
            'iva_rate' => (float) $company->default_iva_rate,
        ]]);

    $contactsJson = $contacts->keyBy('id')->map(fn ($c) => [
        'id' => $c->id,
        'recargo' => (bool) $c->apply_recargo_equivalencia,
        'isp' => (bool) $c->is_isp_reseller,
    ]);
    $pendingJson = $pendingByContact ?? collect();
@endphp

<form method="POST"
      action="{{ $invoice->exists ? route('invoices.update', $invoice) : route('invoices.store') }}"
      x-data="invoiceForm()"
      class="space-y-6">
    @csrf
    @if ($invoice->exists)
        @method('PUT')
    @endif

    <!-- Live Pending Payment Warning -->
    <div x-show="pendingInfo()" x-cloak class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex flex-wrap items-center justify-between gap-3">
        <div>
            <span class="font-bold">Atención · Cliente con pagos pendientes:</span>
            Este cliente tiene <span class="font-bold" x-text="pendingInfo()?.count"></span> documento(s) pendiente(s) por un total de
            <span class="font-bold tabular-nums" x-text="formatEuro(pendingInfo()?.remaining)"></span>.
        </div>
        <a :href="pendingInfo()?.url" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-amber-900 text-white text-xs font-semibold hover:bg-amber-800 transition">
            Ver pagos pendientes →
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-holded-border p-6 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Serie</label>
            <select name="series" x-model="series" {{ $invoice->exists ? 'disabled' : '' }}
                    class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="FAC">FAC · Factura</option>
                <option value="FS">FS · F. Simplificada</option>
                <option value="ALB">ALB · Albarán (0% IVA)</option>
                <option value="REC">REC · Rectificativa</option>
                <option value="PRE">PRE · Presupuesto</option>
            </select>
            @if ($invoice->exists)
                <input type="hidden" name="series" value="{{ $invoice->series }}">
            @endif
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cliente</label>
            <select name="contact_id" x-model="contactId" @change="onContactChange()"
                    class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="">Cliente Contado (Ticket / Particular)</option>
                @foreach ($contacts as $c)
                    <option value="{{ $c->id }}" @selected((string) old('contact_id', $invoice->contact_id) === (string) $c->id)>
                        {{ $c->name }}@if ($c->tax_id) ({{ $c->tax_id }})@endif
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Fecha emisión</label>
            <input type="date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date?->toDateString() ?? now()->toDateString()) }}" required
                   class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Vencimiento</label>
            <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->toDateString()) }}"
                   class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Estado</label>
            <select name="status" class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="pending" @selected(old('status', $invoice->status) === 'pending')>Pendiente</option>
                <option value="paid" @selected(old('status', $invoice->status) === 'paid')>Pagada</option>
                <option value="partial" @selected(old('status', $invoice->status) === 'partial')>Parcial</option>
                <option value="draft" @selected(old('status', $invoice->status) === 'draft')>Borrador</option>
                <option value="cancelled" @selected(old('status', $invoice->status) === 'cancelled')>Anulada</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Régimen de IVA (España)</label>
            <select name="iva_regime" x-model="ivaRegime"
                    class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="general">Régimen General (21% / 10% / 4%)</option>
                <option value="isp">ISP · Inversión Sujeto Pasivo (Móviles B2B · Art. 84)</option>
                <option value="rebu">REBU · Régimen Especial Bienes Usados (0%)</option>
                <option value="exento">Exento de IVA (0%)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Forma de pago</label>
            <select name="payment_method" class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm bg-white">
                <option value="tarjeta" @selected(old('payment_method', $invoice->payment_method) === 'tarjeta')>Tarjeta / TPV</option>
                <option value="efectivo" @selected(old('payment_method', $invoice->payment_method) === 'efectivo')>Efectivo</option>
                <option value="transferencia" @selected(old('payment_method', $invoice->payment_method) === 'transferencia')>Transferencia</option>
                <option value="bizum" @selected(old('payment_method', $invoice->payment_method) === 'bizum')>Bizum</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Retención IRPF (%)</label>
            <input type="number" step="0.01" min="0" max="30" name="irpf_rate" x-model.number="irpfRate"
                   class="w-full px-3 py-2 rounded-lg border border-holded-border text-sm tabular-nums">
        </div>
    </div>

    <!-- Line Items Card -->
    <div class="bg-white rounded-2xl border border-holded-border overflow-hidden">
        <div class="px-6 py-4 border-b border-holded-border flex items-center justify-between">
            <h2 class="text-sm font-display font-bold text-slate-900">Líneas de Factura (Móviles, Accesorios y Servicios)</h2>
            <button type="button" @click="addLine()"
                    class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                + Añadir línea
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-holded-border">
                    <tr>
                        <th class="px-4 py-3 w-48">Catálogo</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3 w-40">IMEI / Nº Serie</th>
                        <th class="px-4 py-3 w-20 text-right">Cant.</th>
                        <th class="px-4 py-3 w-28 text-right">Precio (sin IVA)</th>
                        <th class="px-4 py-3 w-20 text-right">Dto %</th>
                        <th class="px-4 py-3 w-24 text-right">IVA %</th>
                        <th class="px-4 py-3 w-28 text-right">Subtotal</th>
                        <th class="px-4 py-3 w-12"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-holded-border">
                    <template x-for="(item, idx) in items" :key="idx">
                        <tr class="align-top">
                            <td class="px-4 py-3">
                                <select :name="`items[${idx}][product_id]`" x-model="item.product_id" @change="pickProduct(idx)"
                                        class="w-full px-2.5 py-2 rounded-lg border border-holded-border text-xs bg-white">
                                    <option value="">— Libre —</option>
                                    @foreach ($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} ({{ number_format((float) $p->price_without_iva, 2, ',', '.') }}€ · Stock: {{ $p->stock }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" :name="`items[${idx}][description]`" x-model="item.description" required placeholder="Ej: iPhone 16 Pro 256GB Titanio"
                                       class="w-full px-2.5 py-2 rounded-lg border border-holded-border text-xs">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" :name="`items[${idx}][imei_serial]`" x-model="item.imei_serial" placeholder="IMEI opcional"
                                       class="w-full px-2.5 py-2 rounded-lg border border-holded-border text-xs font-mono">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" step="0.01" min="0.01" :max="maxQtyFor(item)" :name="`items[${idx}][quantity]`" x-model.number="item.quantity" required
                                       class="w-full px-2.5 py-2 rounded-lg border text-xs text-right tabular-nums"
                                       :class="stockExceeded(item) ? 'border-rose-500 bg-rose-50 text-rose-700' : 'border-holded-border'">
                                <div x-show="item.product_id && series !== 'PRE'" class="text-[10px] text-right mt-0.5"
                                     :class="stockExceeded(item) ? 'text-rose-600 font-semibold' : 'text-slate-400'">
                                    Disp: <span x-text="productStock(item.product_id)"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" step="0.0001" min="0" :name="`items[${idx}][unit_price]`" x-model.number="item.unit_price" required
                                       class="w-full px-2.5 py-2 rounded-lg border border-holded-border text-xs text-right tabular-nums">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" step="0.01" min="0" max="100" :name="`items[${idx}][discount_percent]`" x-model.number="item.discount_percent"
                                       class="w-full px-2.5 py-2 rounded-lg border border-holded-border text-xs text-right tabular-nums">
                            </td>
                            <td class="px-4 py-3">
                                <select :name="`items[${idx}][iva_rate]`" x-model.number="item.iva_rate" :disabled="ivaRegime !== 'general'"
                                        class="w-full px-2 py-2 rounded-lg border border-holded-border text-xs bg-white text-right">
                                    <option :value="21">21%</option>
                                    <option :value="10">10%</option>
                                    <option :value="4">4%</option>
                                    <option :value="0">0%</option>
                                </select>
                                <template x-if="ivaRegime !== 'general'">
                                    <input type="hidden" :name="`items[${idx}][iva_rate]`" value="0">
                                </template>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums pt-4">
                                <span x-text="formatEuro(lineSubtotal(item))"></span>
                            </td>
                            <td class="px-4 py-3 pt-3.5 text-center">
                                <button type="button" @click="removeLine(idx)" x-show="items.length > 1" class="text-slate-400 hover:text-rose-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Notes & Totals Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-holded-border p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notas visibles en la factura</label>
                <textarea name="notes" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm" placeholder="Garantía, condiciones de pago o mención legal...">{{ old('notes', $invoice->notes) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notas internas (solo PrimeMovil)</label>
                <textarea name="internal_notes" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-holded-border text-sm">{{ old('internal_notes', $invoice->internal_notes) }}</textarea>
            </div>
        </div>

        <!-- Live Spanish IVA Summary Box -->
        <div class="bg-white rounded-2xl border border-holded-border p-6 flex flex-col justify-between">
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Base Imponible</span>
                    <span class="font-semibold text-slate-900 tabular-nums" x-text="formatEuro(totals().subtotal)"></span>
                </div>
                <div class="flex justify-between text-slate-600" x-show="totals().iva > 0 || ivaRegime === 'general'">
                    <span>IVA Repercutido</span>
                    <span class="font-semibold text-slate-900 tabular-nums" x-text="formatEuro(totals().iva)"></span>
                </div>
                <div class="flex justify-between text-amber-700" x-show="totals().recargo > 0">
                    <span>Recargo Equivalencia</span>
                    <span class="font-semibold tabular-nums" x-text="formatEuro(totals().recargo)"></span>
                </div>
                <div class="flex justify-between text-rose-600" x-show="totals().irpf > 0">
                    <span>Retención IRPF (-<span x-text="irpfRate"></span>%)</span>
                    <span class="font-semibold tabular-nums">-<span x-text="formatEuro(totals().irpf)"></span></span>
                </div>
                <div x-show="(totals().iva === 0 && series !== 'PRE' && series !== 'REC') || series === 'ALB'" class="p-2.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                    Sin IVA (0%): se emitirá como <strong>Albarán</strong>, no como Factura.
                </div>
                <div x-show="ivaRegime !== 'general'" class="p-2.5 rounded-lg bg-amber-50 text-amber-800 text-xs">
                    <span x-show="ivaRegime === 'isp'">Inversión del Sujeto Pasivo (Art. 84.Uno.2º.g LIVA): IVA 0% en factura.</span>
                    <span x-show="ivaRegime === 'rebu'">REBU: Régimen Especial de Bienes Usados (IVA incluido en margen).</span>
                    <span x-show="ivaRegime === 'exento'">Operación exenta de IVA.</span>
                </div>
                <hr class="border-holded-border">
                <div class="flex justify-between items-baseline pt-1">
                    <span class="text-base font-display font-bold text-slate-900">TOTAL</span>
                    <span class="text-2xl font-display font-bold text-holded-coral tabular-nums" x-text="formatEuro(totals().total)"></span>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <a href="{{ route('invoices.index') }}" class="flex-1 text-center py-2.5 rounded-lg border border-holded-border text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit" class="flex-1 py-2.5 rounded-lg bg-holded-coral hover:bg-holded-coralHover text-white text-sm font-semibold shadow-sm transition">
                    {{ $invoice->exists ? 'Guardar cambios' : 'Emitir documento' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function invoiceForm() {
    const products = @json($products->keyBy('id'));
    const contacts = @json($contactsJson);
    const pendingMap = @json($pendingJson);
    const recargoMap = { 21: 5.2, 10: 1.4, 4: 0.5, 0: 0 };

    return {
        series: @json(old('series', $invoice->series)),
        contactId: @json((string) old('contact_id', $invoice->contact_id ?? '')),
        ivaRegime: @json(old('iva_regime', $invoice->iva_regime)),
        irpfRate: @json((float) old('irpf_rate', $invoice->irpf_rate)),
        items: @json($initialItems),

        pendingInfo() {
            return this.contactId ? (pendingMap[this.contactId] || null) : null;
        },

        onContactChange() {
            const c = contacts[this.contactId];
            if (c && c.isp) {
                this.ivaRegime = 'isp';
            }
        },
        addLine() {
            this.items.push({ product_id: '', description: '', imei_serial: '', quantity: 1, unit_price: 0, discount_percent: 0, iva_rate: 21 });
        },
        removeLine(idx) {
            this.items.splice(idx, 1);
        },
        pickProduct(idx) {
            const p = products[this.items[idx].product_id];
            if (!p) return;
            this.items[idx].description = p.name;
            this.items[idx].unit_price = Number(p.price_without_iva);
            this.items[idx].iva_rate = Number(p.iva_rate);
            if (this.series !== 'PRE' && Number(this.items[idx].quantity) > Number(p.stock)) {
                this.items[idx].quantity = Math.max(1, Number(p.stock));
            }
        },
        productStock(productId) {
            const p = products[productId];
            return p ? Number(p.stock) : 0;
        },
        maxQtyFor(item) {
            if (!item.product_id || this.series === 'PRE') return null;
            return Math.max(0, this.productStock(item.product_id));
        },
        stockExceeded(item) {
            if (!item.product_id || this.series === 'PRE') return false;
            return Number(item.quantity) > this.productStock(item.product_id);
        },
        lineSubtotal(item) {
            const gross = (Number(item.quantity) || 0) * (Number(item.unit_price) || 0);
            const disc = gross * ((Number(item.discount_percent) || 0) / 100);
            return Math.round((gross - disc) * 100) / 100;
        },
        totals() {
            let subtotal = 0, iva = 0, recargo = 0;
            const c = contacts[this.contactId];
            const applyRecargo = c ? Boolean(c.recargo) : false;

            this.items.forEach(item => {
                const sub = this.lineSubtotal(item);
                const rate = this.ivaRegime === 'general' ? (Number(item.iva_rate) || 0) : 0;
                const recRate = (this.ivaRegime === 'general' && applyRecargo) ? (recargoMap[rate] || 0) : 0;
                subtotal += sub;
                iva += Math.round(sub * (rate / 100) * 100) / 100;
                recargo += Math.round(sub * (recRate / 100) * 100) / 100;
            });

            const irpf = Math.round(subtotal * ((Number(this.irpfRate) || 0) / 100) * 100) / 100;
            const total = Math.round((subtotal + iva + recargo - irpf) * 100) / 100;
            return { subtotal, iva, recargo, irpf, total };
        },
        formatEuro(val) {
            return Number(val || 0).toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
        }
    }
}
</script>
@endpush
