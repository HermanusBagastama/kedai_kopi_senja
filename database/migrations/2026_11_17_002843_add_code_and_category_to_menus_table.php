<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('code')->nullable()->unique()->after('id');

            $table->foreignId('category_id')
                ->nullable()
                ->after('id')
                ->constrained('menu_categories')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['code']);
            $table->dropColumn(['category_id', 'code']);
        });
    }
};
