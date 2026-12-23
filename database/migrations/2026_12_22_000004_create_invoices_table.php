<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('series', ['FAC', 'FS', 'REC', 'PRE'])->default('FAC');
            $table->string('number', 32)->unique();
            $table->unsignedInteger('sequence_number');
            $table->date('issue_date');
            $table->date('due_date')->nullable();
            $table->enum('status', ['draft', 'pending', 'partial', 'paid', 'cancelled'])->default('pending');
            $table->string('payment_method', 32)->default('tarjeta');
            $table->enum('iva_regime', ['general', 'isp', 'rebu', 'exento'])->default('general');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->decimal('iva_total', 12, 2)->default(0);
            $table->decimal('recargo_total', 12, 2)->default(0);
            $table->decimal('irpf_rate', 5, 2)->default(0);
            $table->decimal('irpf_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->foreignId('converted_from_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->timestamps();

            $table->index(['series', 'issue_date']);
            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
