<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->default(0)->after('user_id');
            $table->decimal('service_charge', 12, 2)->default(0)->after('subtotal');
            $table->decimal('tax', 12, 2)->default(0)->after('service_charge');
            $table->unsignedTinyInteger('table_number')->nullable()->after('tax');
            $table->string('payment_method', 20)->nullable()->after('table_number');
        });

        // Menjaga nilai transaksi lama agar tetap konsisten.
        DB::table('orders')->update([
            'subtotal' => DB::raw('total_amount'),
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'service_charge',
                'tax',
                'table_number',
                'payment_method',
            ]);
        });
    }
};
