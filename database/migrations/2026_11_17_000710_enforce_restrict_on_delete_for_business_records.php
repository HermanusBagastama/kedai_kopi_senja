<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // RECIPES
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropForeign(['ingredient_id']);
        });

        Schema::table('recipes', function (Blueprint $table) {
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->restrictOnDelete();

            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->restrictOnDelete();
        });

        // STOCK ENTRIES
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropForeign(['ingredient_id']);
        });

        Schema::table('stock_entries', function (Blueprint $table) {
            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->restrictOnDelete();
        });

        // ORDER ITEMS
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->restrictOnDelete();
        });

        // ORDER ITEM INGREDIENTS
        Schema::table('order_item_ingredients', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
        });

        Schema::table('order_item_ingredients', function (Blueprint $table) {
            $table->foreign('order_item_id')
                ->references('id')
                ->on('order_items')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Kembalikan aturan lama jika migration di-rollback.

        Schema::table('recipes', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropForeign(['ingredient_id']);
        });

        Schema::table('recipes', function (Blueprint $table) {
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->cascadeOnDelete();

            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->cascadeOnDelete();
        });

        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropForeign(['ingredient_id']);
        });

        Schema::table('stock_entries', function (Blueprint $table) {
            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->cascadeOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->cascadeOnDelete();
        });

        Schema::table('order_item_ingredients', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
        });

        Schema::table('order_item_ingredients', function (Blueprint $table) {
            $table->foreign('order_item_id')
                ->references('id')
                ->on('order_items')
                ->cascadeOnDelete();
        });
    }
};
