<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');

            $table->string('payment_reference')->nullable()->after('payment_method');

            $table->timestamp('paid_at')->nullable()->after('payment_reference');

            $table->foreignId('verified_by')
                ->nullable()
                ->after('paid_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);

            $table->dropColumn([
                'payment_method',
                'payment_reference',
                'paid_at',
                'verified_by',
            ]);
        });
    }
};
