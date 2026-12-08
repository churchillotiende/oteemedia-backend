<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->enum('supplier_type', ['Consultant', 'Supplies', 'Tax Agency', 'Utilities']);
            $table->string('company_name')->nullable();
            $table->string('billed_from')->nullable();
            $table->string('shipped_to')->nullable();
            $table->string('billing_rate_level')->nullable();
            $table->string('payment_terms')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('supplier_since')->nullable();
            $table->string('contacts_birthday')->nullable();
            $table->string('website')->nullable();
            $table->string('work_phone')->nullable();
            $table->string('currency')->nullable();
            $table->string('name_on_cheque')->nullable();
            $table->string('credit_limit')->nullable();
            $table->string('tax_code')->nullable();
            $table->string('business_number')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('supplier_type');
            $table->dropColumn('company_name');
            $table->dropColumn('billed_from');
            $table->dropColumn('shipped_to');
            $table->dropColumn('billing_rate_level');
            $table->dropColumn('payment_terms');
            $table->dropColumn('spouse_name');
            $table->dropColumn('supplier_since');
            $table->dropColumn('contacts_birthday');
            $table->dropColumn('website');
            $table->dropColumn('work_phone');
            $table->dropColumn('currency');
            $table->dropColumn('name_on_cheque');
            $table->dropColumn('credit_limit');
            $table->dropColumn('tax_code');
            $table->dropColumn('business_number');
        });
    }
};
