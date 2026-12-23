<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('trade_name')->nullable();
            $table->string('tax_id', 32);
            $table->string('address')->nullable();
            $table->string('postal_code', 16)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('country', 100)->default('España');
            $table->string('phone', 32)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('iban', 40)->nullable();
            $table->decimal('default_iva_rate', 5, 2)->default(21.00);
            $table->string('invoice_prefix', 16)->default('FAC');
            $table->string('simplified_prefix', 16)->default('FS');
            $table->string('quote_prefix', 16)->default('PRE');
            $table->string('credit_prefix', 16)->default('REC');
            $table->text('invoice_footer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
