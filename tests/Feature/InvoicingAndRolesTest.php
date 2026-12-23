<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Invoice;
use App\Models\User;
use App\Services\SpanishTaxService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InvoicingAndRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_spanish_iva_and_recargo_calculation(): void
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

        $isp = SpanishTaxService::calculateInvoiceTotals([
            [
                'description' => 'Lote Xiaomi B2B',
                'quantity' => 5,
                'unit_price' => 200,
                'discount_percent' => 0,
                'iva_rate' => 21,
            ],
        ], 'isp', false, 0);

        $this->assertEquals(1000.00, $isp['subtotal']);
        $this->assertEquals(0.00, $isp['iva_total']);
        $this->assertEquals(1000.00, $isp['total']);
    }

    public function test_admin_can_manage_users_and_operator_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $operator = User::factory()->create(['role' => 'operator', 'is_active' => true]);

        $this->actingAs($operator)->get(route('users.index'))->assertForbidden();

        $this->actingAs($admin)->get(route('users.index'))->assertOk()->assertSee($operator->email);

        $this->actingAs($admin)->put(route('users.update', $operator), [
            'name' => 'Operador Actualizado',
            'email' => $operator->email,
            'role' => 'admin',
            'is_active' => '0',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('users.index'));

        $operator->refresh();
        $this->assertEquals('admin', $operator->role);
        $this->assertFalse($operator->is_active);
        $this->assertTrue(Hash::check('newpassword123', $operator->password));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'role' => 'operator',
            'is_active' => false,
            'password' => Hash::make('secret123'),
        ]);

        $this->post(route('login.post'), [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invoice_creation_payment_and_modelo303(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $contact = Contact::create([
            'name' => 'Cliente Test S.L.',
            'tax_id' => 'B99887766',
            'type' => 'empresa',
            'country' => 'España',
        ]);

        $this->actingAs($admin)->post(route('invoices.store'), [
            'series' => 'FAC',
            'contact_id' => $contact->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'status' => 'pending',
            'payment_method' => 'tarjeta',
            'iva_regime' => 'general',
            'irpf_rate' => 0,
            'items' => [
                [
                    'description' => 'Funda MagSafe',
                    'imei_serial' => '',
                    'quantity' => 2,
                    'unit_price' => 50,
                    'discount_percent' => 0,
                    'iva_rate' => 21,
                ],
            ],
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->assertEquals(100.00, (float) $invoice->subtotal);
        $this->assertEquals(21.00, (float) $invoice->iva_total);
        $this->assertEquals(121.00, (float) $invoice->total);

        $this->actingAs($admin)->post(route('invoices.payment', $invoice), [
            'amount' => 121.00,
            'payment_date' => now()->toDateString(),
            'method' => 'tarjeta',
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);

        $this->actingAs($admin)->get(route('taxes.modelo303'))
            ->assertOk()
            ->assertSee($invoice->number);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Evolución de Ventas e IVA');
    }
}
