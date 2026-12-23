<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use App\Services\SpanishTaxService;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $shops = Company::orderBy('id')->get();
        if ($shops->isEmpty()) {
            $this->call(DatabaseSeeder::class);
            $shops = Company::orderBy('id')->get();
        }

        foreach ($shops as $shopIndex => $shop) {
            $admin = User::where('company_id', $shop->id)->where('role', 'admin')->first()
                ?? User::where('role', 'super_admin')->first();

            $contactsData = [
                ['name' => "Carlos Mendoza ({$shop->city})", 'tax_id' => '12345678Z', 'type' => 'particular', 'email' => 'carlos@gmail.com', 'phone' => '+34 612 345 678', 'address' => 'Calle Mayor 18', 'postal_code' => $shop->postal_code, 'city' => $shop->city, 'province' => $shop->province],
                ['name' => "TecnoDistribuciones {$shop->city} S.L.", 'tax_id' => 'B81234567', 'type' => 'empresa', 'email' => 'compras@tecnodist.es', 'phone' => '+34 914 555 210', 'address' => 'Pol. Ind. Nave 14', 'postal_code' => $shop->postal_code, 'city' => $shop->city, 'province' => $shop->province, 'is_isp_reseller' => true],
                ['name' => "Laura Gómez · Móvil {$shop->city}", 'tax_id' => '50987654K', 'type' => 'autonomo', 'email' => 'laura@movilsur.es', 'phone' => '+34 655 112 233', 'address' => 'Av. Principal 24', 'postal_code' => $shop->postal_code, 'city' => $shop->city, 'province' => $shop->province, 'apply_recargo_equivalencia' => true],
                ['name' => "Grupo Sol {$shop->city} S.A.", 'tax_id' => 'A28445566', 'type' => 'empresa', 'email' => 'facturas@gruposol.es', 'phone' => '+34 915 778 899', 'address' => 'Calle Serrano 62', 'postal_code' => $shop->postal_code, 'city' => $shop->city, 'province' => $shop->province],
                ['name' => "Sofía Navarro ({$shop->city})", 'tax_id' => '47829103M', 'type' => 'particular', 'email' => 'sofia@outlook.es', 'phone' => '+34 644 889 900', 'address' => 'Calle Velázquez 45', 'postal_code' => $shop->postal_code, 'city' => $shop->city, 'province' => $shop->province],
            ];

            $contacts = [];
            foreach ($contactsData as $cd) {
                $cd['company_id'] = $shop->id;
                $contacts[] = Contact::firstOrCreate(
                    ['company_id' => $shop->id, 'tax_id' => $cd['tax_id']],
                    $cd
                );
            }

            $productsData = [
                ['sku' => 'PM-IP16PM-256', 'name' => 'iPhone 16 Pro Max 256GB Titanio', 'category' => 'moviles', 'price_without_iva' => 1197.52, 'iva_rate' => 21, 'stock' => 5],
                ['sku' => 'PM-IP16P-256', 'name' => 'iPhone 16 Pro 256GB Titanio Natural', 'category' => 'moviles', 'price_without_iva' => 1007.44, 'iva_rate' => 21, 'stock' => 8],
                ['sku' => 'PM-SGS25-256', 'name' => 'Samsung Galaxy S25 256GB', 'category' => 'moviles', 'price_without_iva' => 751.24, 'iva_rate' => 21, 'stock' => 10],
                ['sku' => 'PM-XRN14-128', 'name' => 'Xiaomi Redmi Note 14 128GB', 'category' => 'moviles', 'price_without_iva' => 189.26, 'iva_rate' => 21, 'stock' => 20],
                ['sku' => 'PM-APP2-USBC', 'name' => 'Apple AirPods Pro 2 (USB-C)', 'category' => 'accesorios', 'price_without_iva' => 205.79, 'iva_rate' => 21, 'stock' => 12],
                ['sku' => 'PM-ACC-MAG', 'name' => 'Funda MagSafe Silicona Premium', 'category' => 'accesorios', 'price_without_iva' => 20.66, 'iva_rate' => 21, 'stock' => 50],
                ['sku' => 'PM-ACC-CR9H', 'name' => 'Cristal Templado 9H Full Cover', 'category' => 'accesorios', 'price_without_iva' => 12.40, 'iva_rate' => 21, 'stock' => 90],
                ['sku' => 'PM-ACC-CHG20', 'name' => 'Cargador Rápido USB-C 20W PD', 'category' => 'accesorios', 'price_without_iva' => 16.53, 'iva_rate' => 21, 'stock' => 35],
                ['sku' => 'PM-REP-PANT', 'name' => 'Cambio de Pantalla OLED + Mano de Obra', 'category' => 'reparaciones', 'price_without_iva' => 123.97, 'iva_rate' => 21, 'stock' => 99],
                ['sku' => 'PM-REP-BAT', 'name' => 'Sustitución de Batería Original', 'category' => 'reparaciones', 'price_without_iva' => 57.02, 'iva_rate' => 21, 'stock' => 99],
            ];

            $products = [];
            foreach ($productsData as $pd) {
                $pd['company_id'] = $shop->id;
                $products[] = Product::firstOrCreate(
                    ['company_id' => $shop->id, 'sku' => $pd['sku']],
                    $pd
                );
            }

            $methods = ['tarjeta', 'efectivo', 'transferencia', 'bizum'];
            $seriesPool = ['FAC', 'FAC', 'FAC', 'FS', 'FS', 'ALB', 'PRE'];

            for ($i = 0; $i < 24; $i++) {
                $daysAgo = (int) round(($i / 24) * 160) + ($shopIndex * 2);
                $issueDate = now()->subDays($daysAgo);
                $series = $seriesPool[$i % count($seriesPool)];
                $contact = ($series === 'FS' && $i % 2 === 0) ? null : $contacts[$i % count($contacts)];

                $isZeroIva = $series === 'ALB';
                $regime = $isZeroIva ? 'exento' : ($contact?->is_isp_reseller && $i % 3 === 0 ? 'isp' : 'general');
                if ($regime === 'isp' && in_array($series, ['FAC', 'FS'], true)) {
                    $series = 'ALB';
                }

                $lineCount = ($i % 3) + 1;
                $rawItems = [];
                for ($l = 0; $l < $lineCount; $l++) {
                    $prod = $products[($i * 2 + $l) % count($products)];
                    $qty = $prod->category === 'moviles' ? 1 : (($i + $l) % 3) + 1;
                    $imei = $prod->category === 'moviles' ? '35' . str_pad((string) (1000000000000 + ($shop->id * 100000) + $i * 7919 + $l), 13, '0', STR_PAD_LEFT) : null;
                    $rawItems[] = [
                        'product_id' => $prod->id,
                        'description' => $prod->name,
                        'imei_serial' => $imei,
                        'quantity' => $qty,
                        'unit_price' => (float) $prod->price_without_iva,
                        'discount_percent' => ($i % 5 === 0 && $l === 0) ? 5 : 0,
                        'iva_rate' => $isZeroIva ? 0 : (float) $prod->iva_rate,
                    ];
                }

                $applyRecargo = $contact?->apply_recargo_equivalencia ?? false;
                $calc = SpanishTaxService::calculateInvoiceTotals($rawItems, $regime, $applyRecargo, 0);

                $status = match (true) {
                    $daysAgo > 25 && $i % 7 === 0 => 'pending',
                    $daysAgo <= 10 && $i % 3 === 0 => 'pending',
                    $i % 9 === 0 => 'partial',
                    default => 'paid',
                };

                $paidAmount = match ($status) {
                    'paid' => $calc['total'],
                    'partial' => round($calc['total'] * 0.5, 2),
                    default => 0,
                };

                $next = Invoice::nextNumber($series, $issueDate->year, $shop->id);
                $method = $methods[$i % count($methods)];

                $inv = Invoice::create([
                    'company_id' => $shop->id,
                    'user_id' => $admin->id,
                    'contact_id' => $contact?->id,
                    'series' => $series,
                    'number' => $next['number'],
                    'sequence_number' => $next['sequence'],
                    'issue_date' => $issueDate->toDateString(),
                    'due_date' => $series === 'FS' ? $issueDate->toDateString() : $issueDate->copy()->addDays(20)->toDateString(),
                    'status' => $status,
                    'payment_method' => $method,
                    'iva_regime' => $regime,
                    'subtotal' => $calc['subtotal'],
                    'discount_total' => $calc['discount_total'],
                    'iva_total' => $calc['iva_total'],
                    'recargo_total' => $calc['recargo_total'],
                    'irpf_rate' => 0,
                    'irpf_total' => 0,
                    'total' => $calc['total'],
                    'paid_amount' => $paidAmount,
                ]);

                $inv->items()->createMany($calc['items']);

                if ($paidAmount > 0) {
                    $inv->payments()->create([
                        'user_id' => $admin->id,
                        'amount' => $paidAmount,
                        'payment_date' => $issueDate->toDateString(),
                        'method' => $method,
                        'reference' => 'Cobro TPV/Banco',
                    ]);
                }
            }
        }
    }
}
